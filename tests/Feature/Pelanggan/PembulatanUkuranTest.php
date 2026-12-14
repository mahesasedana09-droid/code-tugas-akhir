<?php

namespace Tests\Feature\Pelanggan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box ketentuan tambahan pembulatan ukuran (subbab 2.3.2).
 *
 * Ketentuan Matsu Printing (konfirmasi pemilik): panjang dan lebar spanduk serta
 * neon box dibulatkan ke atas ke kelipatan 0,5 m sebelum dihitung, misalnya
 * 2,3 m × 0,8 m dihitung 2,5 m × 1 m. Stiker tidak dibulatkan.
 */
class PembulatanUkuranTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();

        // Spanduk per m²: kelipatan 0,5 m.
        $this->produk('Spanduk Flexi')->update(['size_rounding' => 0.5]);

        // Neon box kotak disimpan per cm² (Rp1.900.000/m² = Rp190/cm²): kelipatan 50 cm.
        $reklame = $this->produk('Papan Reklame');
        $reklame->update(['size_rounding' => 50]);
        $backlite = $reklame->materials()->create(['name' => 'Backlite', 'is_active' => true]);
        $backlite->prices()->create(['price_region_id' => $this->desa->id, 'price' => 190]);
    }

    /** [panjang, lebar, jumlah, ukuran dihitung, hasil hitung manual (Rp)] — Flexi 280 gr, Kota Rp25.000/m². */
    public static function kasusSpanduk(): array
    {
        return [
            'contoh pemilik 2,3 × 0,8' => ['2,3', '0,8', 1, '2,5 m × 1 m', 62500],      // 2,5 × 1 × 25.000
            'sudah kelipatan 2,5 × 1' => ['2,5', '1', 1, null, 62500],                   // tidak dibulatkan
            'sudah kelipatan 3 × 1, 2 lembar' => ['3', '1', 2, null, 150000],            // contoh proposal tetap sama
            'sedikit di atas kelipatan 2,01 × 1' => ['2,01', '1', 1, '2,5 m × 1 m', 62500],
            'kecil 0,3 × 0,2' => ['0,3', '0,2', 1, '0,5 m × 0,5 m', 6250],               // 0,25 × 25.000
            'pecahan 1,2 × 0,7, 3 lembar' => ['1,2', '0,7', 3, '1,5 m × 1 m', 112500],   // 1,5 × 25.000 × 3
        ];
    }

    #[DataProvider('kasusSpanduk')]
    public function test_ukuran_spanduk_dibulatkan_ke_atas_ke_kelipatan_setengah_meter(string $p, string $l, int $jumlah, ?string $dihitung, int $manual): void
    {
        $response = $this->hitungEstimasi('Spanduk Flexi', 'Matsu Printing Peguyangan', 'Flexi 280 gr', ['panjang' => $p, 'lebar' => $l, 'jumlah' => $jumlah])->assertOk();

        $this->assertSame($manual, $this->totalDiHalaman($response));

        if ($dihitung === null) {
            $response->assertDontSee('Ukuran dihitung');
        } else {
            $response->assertSeeInOrder(['Ukuran', $p.' m × '.$l.' m', 'Ukuran dihitung', $dihitung], false)
                ->assertSee('Ukuran dibulatkan ke atas ke kelipatan 0,5 m');
        }
    }

    public function test_neon_box_per_cm2_dibulatkan_ke_kelipatan_50_cm_sesuai_contoh_pemilik(): void
    {
        // Konfirmasi pemilik: backlite 1,2 m × 0,7 m dihitung 1,5 × 1 × Rp1.900.000 = Rp2.850.000.
        $response = $this->hitungEstimasi('Papan Reklame', 'Central', 'Backlite', ['panjang' => 120, 'lebar' => 70, 'jumlah' => 1])->assertOk();

        $response->assertSeeInOrder(['Ukuran dihitung', '150 cm × 100 cm'], false);
        $this->assertSame(2850000, $this->totalDiHalaman($response));
    }

    public function test_produk_tanpa_pembulatan_dihitung_apa_adanya(): void
    {
        // Stiker 7,5 × 4 cm, Vinyl Glossy Rp7/cm², 20 buah = 30 × 7 × 20.
        $response = $this->hitungEstimasi('Stiker Vinyl', 'Central', 'Vinyl Glossy', ['panjang' => '7,5', 'lebar' => '4', 'jumlah' => 20])->assertOk();

        $response->assertDontSee('Ukuran dihitung');
        $this->assertSame(4200, $this->totalDiHalaman($response));
    }

    public function test_pesan_whatsapp_memuat_ukuran_diminta_dan_ukuran_dihitung(): void
    {
        $wa = $this->tautanWhatsapp($this->hitungEstimasi('Spanduk Flexi', 'Matsu Printing Peguyangan', 'Flexi 280 gr', ['panjang' => '2,3', 'lebar' => '0,8', 'jumlah' => 1]));

        $this->assertStringContainsString('Ukuran: 2,3 m × 0,8 m', $wa['pesan']);
        $this->assertStringContainsString('Ukuran dihitung: 2,5 m × 1 m (2,5 m²)', $wa['pesan']);
        $this->assertStringContainsString('Estimasi harga: Rp62.500', $wa['pesan']);
    }

    public function test_formulir_estimasi_memberi_tahu_pembulatan(): void
    {
        $this->get('/produk/spanduk-flexi')->assertSee('Ukuran dibulatkan ke atas ke kelipatan 0,5 m');
        $this->get('/produk/stiker-vinyl')->assertDontSee('Ukuran dibulatkan');
    }

    public function test_admin_dapat_mengatur_pembulatan_ukuran_lewat_formulir_produk(): void
    {
        $produk = $this->produk('Stiker Vinyl');
        $isian = ['name' => 'Stiker Vinyl', 'category_id' => $produk->category_id, 'price_unit' => 'cm2', 'is_visible' => '1'];

        $this->actingAs($this->admin('Central'))->put('/admin/produk/'.$produk->id, $isian + ['size_rounding' => '2,5'])->assertSessionHasNoErrors();
        $this->assertSame(2.5, $produk->fresh()->sizeRounding());

        $this->put('/admin/produk/'.$produk->id, $isian + ['size_rounding' => ''])->assertSessionHasNoErrors();
        $this->assertNull($produk->fresh()->sizeRounding());

        foreach (['abc', '0', '-1'] as $salah) {
            $this->put('/admin/produk/'.$produk->id, $isian + ['size_rounding' => $salah])->assertSessionHasErrors('size_rounding');
        }
    }

    public function test_produk_per_kotak_tidak_menyimpan_pembulatan(): void
    {
        $produk = $this->produk('Kartu Nama');

        $this->actingAs($this->admin('Central'))->put('/admin/produk/'.$produk->id, [
            'name' => 'Kartu Nama', 'category_id' => $produk->category_id, 'price_unit' => 'box', 'is_visible' => '1', 'size_rounding' => '0,5',
        ])->assertSessionHasNoErrors();

        $this->assertNull($produk->fresh()->size_rounding);
    }
}
