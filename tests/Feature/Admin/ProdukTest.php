<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Material;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box kelola produk (Tabel 2.2 no. 11, skenario UAT A-03, Gambar 2.17–2.18).
 */
class ProdukTest extends TestCase
{
    use DataUji, RefreshDatabase;

    /** Gambar yang diunggah selama pengujian, dihapus kembali setelah tes selesai. */
    private array $gambarUji = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
        $this->actingAs($this->admin('Matsu Printing Sibangkaja'));
    }

    protected function tearDown(): void
    {
        foreach ($this->gambarUji as $nama) {
            File::delete(public_path('uploads/produk/'.$nama));
        }

        parent::tearDown();
    }

    private function isian(array $ubah = []): array
    {
        return array_merge([
            'name' => 'Spanduk Kain',
            'category_id' => Category::where('name', 'Spanduk')->value('id'),
            'price_unit' => 'm2',
            'description' => 'Spanduk berbahan kain yang ringan.',
            'specification' => "Cetak sublim\nJahit tepi",
            'is_visible' => '1',
        ], $ubah);
    }

    public function test_daftar_produk_dapat_dicari_dan_difilter_kategori(): void
    {
        $this->get('/admin/produk?q=vinyl')->assertOk()->assertSee('Stiker Vinyl')->assertDontSee('Spanduk Flexi');

        $stiker = Category::where('name', 'Stiker')->value('id');
        $this->get('/admin/produk?kategori='.$stiker)->assertSee('Stiker Transparan')->assertDontSee('Kartu Nama</b>', false);
    }

    public function test_a03_menambah_produk_beserta_foto_dan_tampil_di_katalog(): void
    {
        $response = $this->post('/admin/produk', $this->isian(['image' => UploadedFile::fake()->image('spanduk.jpg', 800, 600)]));

        $produk = Product::where('name', 'Spanduk Kain')->firstOrFail();
        $this->gambarUji[] = $produk->image;

        $response->assertRedirect(route('admin.bahan.index', ['produk' => $produk->id]));
        $this->assertNotNull($produk->image);
        $this->assertFileExists(public_path('uploads/produk/'.$produk->image));
        $this->assertSame('spanduk-kain', $produk->slug);

        $this->get('/katalog')->assertSee('Spanduk Kain')->assertSee('uploads/produk/'.$produk->image, false);
        $this->get('/produk/spanduk-kain')->assertOk()->assertSee('Spanduk berbahan kain yang ringan.')->assertSee('Jahit tepi');
    }

    public function test_foto_besar_diperkecil_dan_disimpan_sebagai_jpg(): void
    {
        $this->post('/admin/produk', $this->isian(['image' => UploadedFile::fake()->image('foto-hp.png', 3000, 2000)]));

        $produk = Product::where('name', 'Spanduk Kain')->firstOrFail();
        $this->gambarUji[] = $produk->image;

        $this->assertStringEndsWith('.jpg', $produk->image);
        [$lebar, $tinggi] = getimagesize(public_path('uploads/produk/'.$produk->image));
        $this->assertSame(1200, $lebar);
        $this->assertSame(800, $tinggi);
    }

    public function test_halaman_produk_memuat_pratinjau_tautan_untuk_whatsapp(): void
    {
        $this->post('/admin/produk', $this->isian(['image' => UploadedFile::fake()->image('spanduk.jpg', 600, 400)]));
        $produk = Product::where('name', 'Spanduk Kain')->firstOrFail();
        $this->gambarUji[] = $produk->image;

        $this->get('/produk/spanduk-kain')
            ->assertSee('<meta property="og:title" content="Spanduk Kain · Matsu Printing">', false)
            ->assertSee('<meta property="og:image" content="'.$produk->imageUrl().'">', false);
    }

    public function test_a03_mengubah_produk_dan_perubahan_tampil_di_katalog(): void
    {
        $produk = $this->produk('Papan Reklame');

        $this->put('/admin/produk/'.$produk->id, $this->isian([
            'name' => 'Papan Nama Toko',
            'category_id' => $produk->category_id,
            'price_unit' => 'cm2',
            'description' => 'Deskripsi baru papan nama.',
        ]))->assertRedirect('/admin/produk');

        $this->get('/produk/papan-nama-toko')->assertOk()->assertSee('Deskripsi baru papan nama.');
        $this->get('/katalog')->assertSee('Papan Nama Toko')->assertDontSee('Papan Reklame');
    }

    public function test_a03_menghapus_produk_beserta_bahannya(): void
    {
        $produk = $this->produk('Stiker Vinyl');

        $this->delete('/admin/produk/'.$produk->id)->assertSessionHas('success', 'Produk berhasil dihapus');

        $this->assertModelMissing($produk);
        $this->assertSame(0, Material::where('product_id', $produk->id)->count());
        $this->get('/katalog')->assertDontSee('Stiker Vinyl');
    }

    public function test_status_tampil_menyembunyikan_produk_dari_katalog(): void
    {
        $produk = $this->produk('Kartu Nama');

        $this->put('/admin/produk/'.$produk->id, $this->isian([
            'name' => 'Kartu Nama', 'category_id' => $produk->category_id, 'price_unit' => 'box', 'is_visible' => null,
        ]));

        $this->get('/katalog')->assertDontSee('Kartu Nama</div>', false);
        $this->get('/produk/kartu-nama')->assertNotFound();
    }

    public function test_gambar_selain_jpg_png_ditolak(): void
    {
        $this->post('/admin/produk', $this->isian(['image' => UploadedFile::fake()->create('katalog.pdf', 100, 'application/pdf')]))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('products', ['name' => 'Spanduk Kain']);
    }

    public function test_gambar_lebih_dari_2_mb_ditolak(): void
    {
        $this->post('/admin/produk', $this->isian(['image' => UploadedFile::fake()->image('besar.jpg')->size(2500)]))
            ->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2 MB.']);
    }

    public function test_isian_wajib_produk_divalidasi(): void
    {
        $this->post('/admin/produk', ['name' => '', 'category_id' => '', 'price_unit' => 'per-lembar'])
            ->assertSessionHasErrors(['name', 'category_id', 'price_unit']);

        $this->post('/admin/produk', $this->isian(['name' => 'Spanduk Flexi']))->assertSessionHasErrors('name');
    }
}
