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
        'stiker-ritrama' => 'StickerGiant, Flickr, CC BY 2.0',
        'stiker-cetak-a3' => 'StickerGiant, Flickr, CC BY 2.0',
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
     * Memasang foto asli: foto pertama jadi foto utama dan sisanya galeri. Dijalankan ulang
     * akan menyamakan foto bawaan dengan isi folder, sedangkan foto utama dan galeri yang
     * diunggah admin sendiri tidak disentuh.
     */
    private function seedRealPhotos(string $slug, string $directory, string $target): void
    {
        $product = Product::where('slug', $slug)->first();
        $files = collect(File::files($directory))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png'], true))
            ->sortBy(fn ($file) => $file->getFilename())
            ->values();

        if (! $product || $files->isEmpty()) {
            return;
        }

        $seeded = fn (?string $name) => $name === null || str_starts_with($name, 'contoh-') || str_starts_with($name, 'asli-');
        $replaceMain = $seeded($product->image);

        if ($replaceMain && $product->image) {
            File::delete($target.'/'.$product->image);
        }

        // Galeri bawaan lama dibuang dulu, galeri unggahan admin tetap.
        $product->images()->where('image', 'like', 'asli-%')->get()->each(function ($photo) use ($target) {
            File::delete($target.'/'.$photo->image);
            $photo->delete();
        });

        foreach ($files as $i => $file) {
            $name = 'asli-'.$slug.'-'.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT).'.'.strtolower($file->getExtension());

            if ($i === 0) {
                if ($replaceMain) {
                    File::copy($file->getPathname(), $target.'/'.$name);
                    $product->update(['image' => $name, 'image_credit' => null]);
                }

                continue;
            }

            File::copy($file->getPathname(), $target.'/'.$name);
            $product->images()->create(['image' => $name, 'sort_order' => $i]);
        }
    }
}
