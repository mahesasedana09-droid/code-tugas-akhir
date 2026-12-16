<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Foto produk awal. Produk yang punya foto asli hasil kerja Matsu Printing
 * (folder seeders/images/produk/asli/{slug}) memakai foto pertama sebagai foto utama
 * dan sisanya sebagai galeri "contoh hasil". Produk lain memakai foto contoh dari
 * Flickr berlisensi Creative Commons Attribution (CC BY). Hanya mengisi produk yang belum memiliki foto, sehingga foto
 * yang sudah diunggah admin tidak tertimpa. Ganti dengan foto asli melalui halaman admin.
 */
class ProductImageSeeder extends Seeder
{
    /** slug produk => kredit foto (wajib dicantumkan sesuai lisensi CC BY). */
    public const PHOTOS = [
        'spanduk-banner-outdoor' => 'Plan It Green Printing, Flickr, CC BY 2.0',
        'stiker-ritrama' => 'StickerGiant, Flickr, CC BY 2.0',
        'stiker-cetak-a3' => 'StickerGiant, Flickr, CC BY 2.0',
        'neon-box-bulat' => 'Coastal Creative Printing, Flickr, CC BY 2.0',
        'kartu-nama' => 'Sean MacEntee, Flickr, CC BY 2.0',
    ];

    public function run(): void
    {
        $target = public_path('uploads/produk');
        File::ensureDirectoryExists($target);

        foreach (File::directories(database_path('seeders/images/produk/asli')) as $directory) {
            $this->seedRealPhotos(basename($directory), $directory, $target);
        }

        foreach (self::PHOTOS as $slug => $credit) {
            $product = Product::where('slug', $slug)->first();
            $source = database_path('seeders/images/produk/'.$slug.'.jpg');

            if (! $product || $product->image || ! File::exists($source)) {
                continue;
            }

            $name = 'contoh-'.$slug.'.jpg';
            File::copy($source, $target.'/'.$name);
            $product->update(['image' => $name, 'image_credit' => 'Foto contoh: '.$credit]);
        }
    }

    /**
     * Memasang foto asli bila produk belum punya foto atau masih memakai foto contoh,
     * dan galerinya masih kosong, sehingga unggahan admin tidak tertimpa.
     */
    private function seedRealPhotos(string $slug, string $directory, string $target): void
    {
        $product = Product::where('slug', $slug)->first();
        $files = collect(File::files($directory))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png'], true))
            ->sortBy(fn ($file) => $file->getFilename())
            ->values();

        $usesSample = ! $product?->image || str_starts_with($product->image, 'contoh-');
        if (! $product || $files->isEmpty() || ! $usesSample || $product->images()->exists()) {
            return;
        }

        if ($product->image) {
            File::delete($target.'/'.$product->image);
        }

        foreach ($files as $i => $file) {
            $name = 'asli-'.$slug.'-'.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT).'.'.strtolower($file->getExtension());
            File::copy($file->getPathname(), $target.'/'.$name);

            if ($i === 0) {
                $product->update(['image' => $name, 'image_credit' => null]);
            } else {
                $product->images()->create(['image' => $name, 'sort_order' => $i]);
            }
        }
    }
}
