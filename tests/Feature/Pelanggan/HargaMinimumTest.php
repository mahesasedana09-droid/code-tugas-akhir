<?php

namespace Tests\Feature\Pelanggan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box ketentuan tambahan ukuran minimum (subbab 2.3.2).
 *
 * Ketentuan Matsu Printing (konfirmasi pemilik): cutting stiker tidak dapat dibuat
 * bila harga per buahnya di bawah Rp5.000, karena stiker yang terlalu kecil
 * (misalnya 5 cm × 3 cm) tidak terbaca mesin cutting.
 */
class HargaMinimumTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();

        // Cutting stiker Oracal Rp65/cm², harga minimum Rp5.000 per buah.
        $stiker = $this->produk('Stiker Vinyl');
        $stiker->update(['min_unit_price' => 5000]);
        $oracal = $stiker->materials()->create(['name' => 'Oracal', 'is_active' => true]);
        $oracal->prices()->create(['price_region_id' => $this->desa->id, 'price' => 65]);
    }

    public function test_ukuran_terlalu_kecil_ditolak_sesuai_contoh_pemilik(): void
    {
        // 5 cm × 3 cm × Rp65 = Rp975 per buah, di bawah Rp5.000.
        $this->hitungEstimasi('Stiker Vinyl', 'Central', 'Oracal', ['panjang' => 5, 'lebar' => 3, 'jumlah' => 1])
            ->assertRedirect(route('product', $this->produk('Stiker Vinyl')))
            ->assertSessionHasErrors(['panjang' => 'Ukuran terlalu kecil untuk dikerjakan. Harga per buah minimal Rp5.000, ukuran ini baru Rp975. Perbesar ukurannya.']);
    }

    public function test_jumlah_banyak_tidak_meloloskan_ukuran_yang_terlalu_kecil(): void
    {
        // Total 100 buah = Rp97.500, tetapi tiap buah tetap terlalu kecil untuk mesin cutting.
        $this->hitungEstimasi('Stiker Vinyl', 'Central', 'Oracal', ['panjang' => 5, 'lebar' => 3, 'jumlah' => 100])
            ->assertSessionHasErrors('panjang');
    }

    public function test_ukuran_tepat_di_batas_dan_di_atasnya_dihitung(): void
    {
        // 10 cm × 8 cm × Rp65 = Rp5.200 per buah.
        $response = $this->hitungEstimasi('Stiker Vinyl', 'Central', 'Oracal', ['panjang' => 10, 'lebar' => 8, 'jumlah' => 2])->assertOk();
        $this->assertSame(10400, $this->totalDiHalaman($response));

        // 10 cm × 10 cm × Rp50 = Rp5.000, tepat di batas.
        $this->bahan('Stiker Vinyl', 'Oracal')->prices()->update(['price' => 50]);
        $response = $this->hitungEstimasi('Stiker Vinyl', 'Central', 'Oracal', ['panjang' => 10, 'lebar' => 10, 'jumlah' => 1])->assertOk();
        $this->assertSame(5000, $this->totalDiHalaman($response));
    }

    public function test_produk_tanpa_harga_minimum_tidak_dibatasi(): void
    {
        // Papan Reklame tidak memiliki harga minimum: 2 cm × 2 cm × Rp17 = Rp68 tetap dihitung.
        $response = $this->hitungEstimasi('Papan Reklame', 'Central', 'Akrilik 3 mm', ['panjang' => 2, 'lebar' => 2, 'jumlah' => 1])->assertOk();
        $this->assertSame(68, $this->totalDiHalaman($response));
    }

    public function test_formulir_estimasi_memberi_tahu_harga_minimum(): void
    {
        $this->get('/produk/stiker-vinyl')->assertSee('Harga per buah minimal Rp5.000');
        $this->get('/produk/papan-reklame')->assertDontSee('Harga per buah minimal');
    }

    public function test_admin_dapat_mengatur_harga_minimum_lewat_formulir_produk(): void
    {
        $produk = $this->produk('Papan Reklame');
        $isian = ['name' => 'Papan Reklame', 'category_id' => $produk->category_id, 'price_unit' => 'cm2', 'is_visible' => '1'];

        $this->actingAs($this->admin('Central'))->put('/admin/produk/'.$produk->id, $isian + ['min_unit_price' => '5.000'])->assertSessionHasNoErrors();
        $this->assertSame(5000.0, $produk->fresh()->minUnitPrice());

        $this->put('/admin/produk/'.$produk->id, $isian + ['min_unit_price' => ''])->assertSessionHasNoErrors();
        $this->assertNull($produk->fresh()->minUnitPrice());

        foreach (['abc', '0', '-100'] as $salah) {
            $this->put('/admin/produk/'.$produk->id, $isian + ['min_unit_price' => $salah])->assertSessionHasErrors('min_unit_price');
        }
    }
}
