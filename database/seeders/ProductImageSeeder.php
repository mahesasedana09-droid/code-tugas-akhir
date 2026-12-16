<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Foto contoh produk dari Flickr dan Wikimedia Commons berlisensi Creative Commons
 * Attribution (CC BY). Hanya mengisi produk yang belum memiliki foto, sehingga foto
 * yang sudah diunggah admin tidak tertimpa. Ganti dengan foto asli melalui halaman admin.
 */
class ProductImageSeeder extends Seeder
{
    /** slug produk => kredit foto (wajib dicantumkan sesuai lisensi CC BY). */
    public const PHOTOS = [
        'spanduk-banner-outdoor' => 'Plan It Green Printing, Flickr, CC BY 2.0',
        'cutting-stiker' => 'chris.rycroft, Flickr, CC BY 2.0',
        'stiker-ritrama' => 'StickerGiant, Flickr, CC BY 2.0',
        'stiker-cetak-a3' => 'StickerGiant, Flickr, CC BY 2.0',
        'neon-box-kotak' => 'Coastal Creative Printing, Flickr, CC BY 2.0',
        'neon-box-bulat' => 'Coastal Creative Printing, Flickr, CC BY 2.0',
        'huruf-timbul' => 'Achim Hering, Wikimedia Commons, CC BY 3.0',
        'plang-nama' => 'Matt Jackson, Flickr, CC BY 2.0',
        'kartu-nama' => 'Sean MacEntee, Flickr, CC BY 2.0',
    ];

    public function run(): void
    {
        $target = public_path('uploads/produk');
        File::ensureDirectoryExists($target);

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
}
