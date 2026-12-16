<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ProductImageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * Foto contoh produk berlisensi CC BY: terpasang lewat seeder, kreditnya tampil,
 * dan tidak menimpa foto yang diunggah admin.
 */
class FotoContohProdukTest extends TestCase
{
    use RefreshDatabase;

    /** Foto yang sudah ada sebelum tes, agar tidak ikut terhapus. */
    private array $sebelumnya = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->sebelumnya = File::files(public_path('uploads/produk'));
        $this->sebelumnya = array_map(fn ($f) => $f->getFilename(), $this->sebelumnya);
    }

    protected function tearDown(): void
    {
        foreach (File::files(public_path('uploads/produk')) as $file) {
            if (! in_array($file->getFilename(), $this->sebelumnya, true)) {
                File::delete($file->getPathname());
            }
        }

        parent::tearDown();
    }

    public function test_semua_produk_awal_mendapat_foto_dan_foto_contoh_berkredit(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (Product::all() as $product) {
            $this->assertNotNull($product->image, $product->name.' belum punya foto');
            $this->assertFileExists(public_path('uploads/produk/'.$product->image));

            if (str_starts_with($product->image, 'contoh-')) {
                $this->assertStringStartsWith('Foto contoh:', $product->image_credit);
            } else {
                $this->assertNull($product->image_credit);
            }
        }

        $kartu = Product::where('slug', 'kartu-nama')->first();
        $this->get('/produk/'.$kartu->slug)->assertOk()
            ->assertSee('uploads/produk/'.$kartu->image, false)
            ->assertSee('Sean MacEntee, Flickr, CC BY 2.0')
            ->assertDontSee('Contoh hasil pengerjaan kami');
        $this->get('/katalog')->assertSee('uploads/produk/'.$kartu->image, false);
    }

    public function test_foto_asli_jadi_foto_utama_dan_sisanya_galeri_contoh_hasil(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['spanduk-banner-outdoor' => 1, 'cutting-stiker' => 3, 'huruf-timbul' => 5, 'neon-box-kotak' => 4, 'neon-box-bulat' => 2, 'plang-nama' => 7] as $slug => $jumlah) {
            $produk = Product::where('slug', $slug)->first();
            $this->assertSame('asli-'.$slug.'-01.jpg', $produk->image);
            $this->assertNull($produk->image_credit);
            $this->assertCount($jumlah - 1, $produk->images);

            $halaman = $this->get('/produk/'.$slug)->assertOk()->assertDontSee('Foto contoh:');
            if ($jumlah > 1) {
                $halaman->assertSee('Contoh hasil pengerjaan kami');
            }
            foreach ($produk->images as $foto) {
                $this->assertFileExists(public_path('uploads/produk/'.$foto->image));
                $halaman->assertSee($foto->url(), false);
            }
        }

        // Seeder dijalankan ulang tidak menggandakan galeri dan tidak membuang galeri unggahan admin.
        $plang = Product::where('slug', 'plang-nama')->first();
        $plang->images()->create(['image' => 'unggahan-admin.jpg', 'sort_order' => 99]);
        $this->seed(ProductImageSeeder::class);
        $this->assertSame(7, $plang->images()->count());
        $this->assertTrue($plang->images()->where('image', 'unggahan-admin.jpg')->exists());
    }

    public function test_admin_dapat_menambah_dan_menghapus_foto_contoh_hasil(): void
    {
        $this->seed(DatabaseSeeder::class);
        $produk = Product::where('slug', 'kartu-nama')->first();
        $admin = \App\Models\User::first();
        $isian = [
            'name' => $produk->name,
            'category_id' => $produk->category_id,
            'price_unit' => $produk->price_unit,
            'is_visible' => '1',
        ];

        $this->actingAs($admin)->put('/admin/produk/'.$produk->id, $isian + [
            'gallery' => [UploadedFile::fake()->image('a.jpg', 600, 400), UploadedFile::fake()->image('b.png', 600, 400)],
        ])->assertSessionHasNoErrors();

        $foto = $produk->images()->get();
        $this->assertCount(2, $foto);
        $this->get('/admin/produk/'.$produk->id.'/ubah')->assertSee($foto[0]->url(), false);

        $this->put('/admin/produk/'.$produk->id, $isian + ['delete_images' => [$foto[0]->id]])->assertSessionHasNoErrors();
        $this->assertSame([$foto[1]->id], $produk->images()->pluck('id')->all());
        $this->assertFileDoesNotExist(public_path('uploads/produk/'.$foto[0]->image));

        // Foto tambahan selain JPG/PNG ditolak.
        $this->put('/admin/produk/'.$produk->id, $isian + [
            'gallery' => [UploadedFile::fake()->create('katalog.pdf', 100, 'application/pdf')],
        ])->assertSessionHasErrors('gallery.0');

        // Menghapus produk ikut menghapus berkas galerinya.
        $sisa = $produk->images()->first();
        $this->delete('/admin/produk/'.$produk->id);
        $this->assertFileDoesNotExist(public_path('uploads/produk/'.$sisa->image));
    }

    public function test_foto_unggahan_admin_tidak_tertimpa_dan_kredit_hilang(): void
    {
        $this->seed(DatabaseSeeder::class);
        $produk = Product::where('slug', 'kartu-nama')->first();

        $this->actingAs(\App\Models\User::first())->put('/admin/produk/'.$produk->id, [
            'name' => $produk->name,
            'category_id' => $produk->category_id,
            'price_unit' => $produk->price_unit,
            'is_visible' => '1',
            'image' => UploadedFile::fake()->image('kartu-asli.jpg', 800, 600),
        ])->assertSessionHasNoErrors();

        $produk->refresh();
        $this->assertStringStartsNotWith('contoh-', $produk->image);
        $this->assertNull($produk->image_credit);

        $this->seed(ProductImageSeeder::class);
        $this->assertSame($produk->image, $produk->fresh()->image);
        $this->get('/produk/'.$produk->slug)->assertDontSee('Foto contoh:');
    }
}
