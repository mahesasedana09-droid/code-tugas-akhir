<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box kelola kategori (Tabel 2.2 no. 10, skenario UAT A-02, Gambar 2.16).
 */
class KategoriTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
        $this->actingAs($this->admin('Central'));
    }

    public function test_daftar_kategori_menampilkan_jumlah_produk(): void
    {
        $this->get('/admin/kategori')->assertOk()->assertSee('Spanduk')->assertSee('Kartu Nama');
    }

    public function test_a02_menambah_kategori_dan_tampil_di_katalog_setelah_berisi_produk(): void
    {
        $this->post('/admin/kategori', ['name' => 'Brosur', 'description' => 'Brosur promosi'])
            ->assertSessionHas('success', 'Kategori berhasil ditambahkan');

        $kategori = Category::where('name', 'Brosur')->firstOrFail();
        $this->assertSame('brosur', $kategori->slug);

        $kategori->products()->create(['name' => 'Brosur A4', 'slug' => 'brosur-a4', 'price_unit' => 'cm2', 'is_visible' => true]);
        $this->get('/katalog')->assertSee('Brosur');
        $this->get('/')->assertOk()->assertSee('Brosur');
    }

    public function test_a02_mengubah_nama_kategori_dan_perubahan_tampil_di_katalog(): void
    {
        $kategori = Category::where('name', 'Reklame')->firstOrFail();

        $this->put('/admin/kategori/'.$kategori->id, ['name' => 'Papan Nama & Reklame'])
            ->assertSessionHas('success', 'Kategori berhasil diperbarui');

        $this->assertSame('papan-nama-reklame', $kategori->fresh()->slug);
        $this->get('/katalog')->assertSee('Papan Nama &amp; Reklame', false);
    }

    public function test_a02_menghapus_kategori_kosong(): void
    {
        $kategori = Category::create(['name' => 'Kosong', 'slug' => 'kosong']);

        $this->delete('/admin/kategori/'.$kategori->id)->assertSessionHas('success', 'Kategori berhasil dihapus');
        $this->assertModelMissing($kategori);
    }

    public function test_kategori_yang_masih_memiliki_produk_tidak_dapat_dihapus(): void
    {
        $kategori = Category::where('name', 'Spanduk')->firstOrFail();

        $this->delete('/admin/kategori/'.$kategori->id)->assertSessionHas('error');
        $this->assertModelExists($kategori);
    }

    public function test_nama_kategori_wajib_diisi_dan_tidak_boleh_sama(): void
    {
        $this->post('/admin/kategori', ['name' => ''])->assertSessionHasErrors('name');
        $this->post('/admin/kategori', ['name' => 'Spanduk'])->assertSessionHasErrors('name');
        $this->assertSame(1, Category::where('name', 'Spanduk')->count());
    }
}
