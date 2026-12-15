<?php

namespace Tests\Feature\Admin;

use App\Models\Material;
use App\Models\MaterialPrice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box kelola bahan dan harga per wilayah cabang
 * (Tabel 2.2 no. 12, skenario UAT A-04, Gambar 2.19).
 */
class BahanHargaTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
    }

    private function hargaDi(Material $bahan, string $wilayah): ?float
    {
        $regionId = $wilayah === 'Desa' ? $this->desa->id : $this->kota->id;

        return $bahan->fresh()->priceInRegion($regionId);
    }

    public function test_halaman_bahan_menampilkan_harga_wilayah_cabang_admin(): void
    {
        $this->actingAs($this->admin('Matsu Printing Peguyangan'))
            ->get('/admin/bahan?produk='.$this->produk('Spanduk Flexi')->id)
            ->assertOk()
            ->assertSee('Flexi 280 gr')
            ->assertSee('Kota');
    }

    public function test_a04_ubah_harga_tersimpan_dan_langsung_dipakai_estimasi_cabang_tersebut(): void
    {
        $bahan = $this->bahan('Spanduk Flexi', 'Flexi 280 gr');

        $this->actingAs($this->admin('Matsu Printing Peguyangan'))
            ->put('/admin/bahan/'.$bahan->id, ['name' => 'Flexi 280 gr', 'price' => '26.500', 'is_active' => '1'])
            ->assertSessionHas('success', 'Harga bahan berhasil diperbarui');

        $this->assertSame(26500.0, $this->hargaDi($bahan, 'Kota'));
        $this->assertSame(28000.0, $this->hargaDi($bahan, 'Desa'), 'Harga wilayah lain tidak boleh berubah.');

        $kota = $this->hitungEstimasi('Spanduk Flexi', 'Matsu Printing Peguyangan', 'Flexi 280 gr', ['panjang' => 3, 'lebar' => 1, 'jumlah' => 2]);
        $desa = $this->hitungEstimasi('Spanduk Flexi', 'Central', 'Flexi 280 gr', ['panjang' => 3, 'lebar' => 1, 'jumlah' => 2]);
        $this->assertSame(159000, $this->totalDiHalaman($kota));
        $this->assertSame(168000, $this->totalDiHalaman($desa));
    }

    public function test_a04_admin_desa_mengubah_harga_berlaku_untuk_central_dan_sibangkaja(): void
    {
        $bahan = $this->bahan('Kartu Nama', 'Linen');

        $this->actingAs($this->admin('Matsu Printing Sibangkaja'))
            ->put('/admin/bahan/'.$bahan->id, ['name' => 'Linen', 'price' => '60000', 'is_active' => '1']);

        foreach (['Central', 'Matsu Printing Sibangkaja'] as $cabang) {
            $this->assertSame(120000, $this->totalDiHalaman($this->hitungEstimasi('Kartu Nama', $cabang, 'Linen', ['jumlah' => 2])));
        }
        $this->assertSame(100000, $this->totalDiHalaman($this->hitungEstimasi('Kartu Nama', 'Matsu Printing Peguyangan', 'Linen', ['jumlah' => 2])));
    }

    public function test_menambah_bahan_baru_hanya_mengisi_harga_wilayah_admin(): void
    {
        $produk = $this->produk('Stiker Vinyl');

        $this->actingAs($this->admin('Central'))
            ->post('/admin/bahan', ['product_id' => $produk->id, 'name' => 'Vinyl Hologram', 'price' => '12', 'is_active' => '1'])
            ->assertRedirect(route('admin.bahan.index', ['produk' => $produk->id]));

        $bahan = $this->bahan('Stiker Vinyl', 'Vinyl Hologram');
        $this->assertSame(12.0, $this->hargaDi($bahan, 'Desa'));
        $this->assertNull($this->hargaDi($bahan, 'Kota'));

        $this->get('/produk/stiker-vinyl')->assertSee('Vinyl Hologram');
    }

    public function test_harga_bukan_angka_nol_atau_negatif_ditolak(): void
    {
        $bahan = $this->bahan('Stiker Vinyl', 'Vinyl Glossy');
        $this->actingAs($this->admin('Central'));

        foreach (['', 'abc', '0', '-5'] as $harga) {
            $this->put('/admin/bahan/'.$bahan->id, ['name' => 'Vinyl Glossy', 'price' => $harga, 'is_active' => '1'])
                ->assertSessionHasErrors('price');
        }

        $this->assertSame(7.0, $this->hargaDi($bahan, 'Desa'));
    }

    public function test_menonaktifkan_bahan_menghapusnya_dari_pilihan_estimasi(): void
    {
        $bahan = $this->bahan('Papan Reklame', 'ACP');

        $this->actingAs($this->admin('Central'))
            ->put('/admin/bahan/'.$bahan->id, ['name' => 'ACP', 'price' => '22']);

        $this->assertFalse($bahan->fresh()->is_active);
        $this->get('/produk/papan-reklame')->assertDontSee('ACP –', false);
    }

    public function test_hapus_harga_hanya_wilayah_sendiri_dan_bahan_tetap_ada_di_wilayah_lain(): void
    {
        $bahan = $this->bahan('Spanduk Flexi', 'Flexi 340 gr');

        $this->actingAs($this->admin('Matsu Printing Peguyangan'))->delete('/admin/bahan/'.$bahan->id);

        $this->assertModelExists($bahan);
        $this->assertNull($this->hargaDi($bahan, 'Kota'));
        $this->assertSame(33000.0, $this->hargaDi($bahan, 'Desa'));

        // Bahan ikut terhapus bila tidak ada lagi harga di wilayah mana pun.
        $this->actingAs($this->admin('Central'))->delete('/admin/bahan/'.$bahan->id);
        $this->assertModelMissing($bahan);
        $this->assertSame(0, MaterialPrice::where('material_id', $bahan->id)->count());
    }
}
