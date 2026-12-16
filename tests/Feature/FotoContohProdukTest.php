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

    public function test_semua_produk_awal_mendapat_foto_contoh_dengan_kredit(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (Product::all() as $product) {
            $this->assertNotNull($product->image, $product->name.' belum punya foto');
            $this->assertFileExists(public_path('uploads/produk/'.$product->image));
            $this->assertStringStartsWith('Foto contoh:', $product->image_credit);
        }

        $spanduk = Product::where('slug', 'spanduk-banner-outdoor')->first();
        $this->get('/produk/'.$spanduk->slug)->assertOk()
            ->assertSee('uploads/produk/'.$spanduk->image, false)
            ->assertSee('Plan It Green Printing, Flickr, CC BY 2.0');
        $this->get('/katalog')->assertSee('uploads/produk/'.$spanduk->image, false);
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
