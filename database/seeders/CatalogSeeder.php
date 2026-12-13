<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PriceRegion;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Spanduk' => [
                'description' => 'Spanduk dan banner untuk promosi usaha, acara, sekolah, dan desa.',
                'products' => [
                    [
                        'name' => 'Spanduk Flexi',
                        'unit' => 'm2',
                        'featured' => true,
                        'description' => 'Spanduk cetak full color untuk promosi usaha, acara, dan kegiatan sekolah atau desa.',
                        'specification' => "Cetak full color\nFinishing mata ayam di setiap sudut\nResolusi cetak 720 dpi",
                        'materials' => [['Flexi 280 gr', 28000, 25000], ['Flexi 340 gr', 33000, 30000], ['Korcin', 44000, 40000], ['Albatros', 60000, 55000, false]],
                    ],
                    [
                        'name' => 'Spanduk Kain',
                        'unit' => 'm2',
                        'description' => 'Spanduk berbahan kain yang ringan dan mudah dilipat.',
                        'specification' => "Cetak sublim\nJahit tepi",
                        'materials' => [['Kain Satin', 50000, 45000], ['Kain Taslan', 55000, 50000]],
                    ],
                ],
            ],
            'Stiker' => [
                'description' => 'Stiker label produk, kemasan, dan dekorasi.',
                'products' => [
                    [
                        'name' => 'Stiker Vinyl',
                        'unit' => 'cm2',
                        'featured' => true,
                        'description' => 'Stiker vinyl tahan air untuk label produk dan kemasan.',
                        'specification' => "Tahan air\nBisa potong sesuai bentuk (cutting)",
                        'materials' => [['Vinyl Glossy', 7, 6], ['Vinyl Doff', 8, 7], ['Vinyl Chromo', 6, 5]],
                    ],
                    [
                        'name' => 'Stiker Transparan',
                        'unit' => 'cm2',
                        'visible' => false,
                        'description' => 'Stiker bening untuk kaca dan kemasan transparan.',
                        'specification' => 'Bahan transparan, cetak full color',
                        'materials' => [['Transparan Glossy', 9, 8], ['Transparan Doff', 10, 9]],
                    ],
                ],
            ],
            'Reklame' => [
                'description' => 'Papan reklame dan papan nama usaha.',
                'products' => [
                    [
                        'name' => 'Papan Reklame',
                        'unit' => 'cm2',
                        'featured' => true,
                        'description' => 'Papan reklame untuk toko, kantor, dan instansi.',
                        'specification' => "Rangka besi hollow\nCetak full color",
                        'materials' => [['Akrilik 3 mm', 17, 15], ['ACP', 22, 20], ['Plat Galvanis', 20, 18]],
                    ],
                ],
            ],
            'Kartu Nama' => [
                'description' => 'Kartu nama untuk pribadi dan usaha.',
                'products' => [
                    [
                        'name' => 'Kartu Nama',
                        'unit' => 'box',
                        'featured' => true,
                        'description' => 'Kartu nama cetak dua sisi untuk pribadi dan usaha.',
                        'specification' => "Isi 100 lembar per kotak\nUkuran 9 × 5,5 cm",
                        'materials' => [['Art Carton 260 gr', 38000, 35000], ['Art Carton 310 gr', 43000, 40000], ['Linen', 55000, 50000]],
                    ],
                ],
            ],
        ];

        // Harga contoh: [nama bahan, harga wilayah Desa, harga wilayah Kota, aktif].
        $desa = PriceRegion::where('name', 'Desa')->value('id');
        $kota = PriceRegion::where('name', 'Kota')->value('id');

        foreach ($catalog as $categoryName => $data) {
            $category = Category::query()->updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'description' => $data['description']],
            );

            foreach ($data['products'] as $item) {
                $product = Product::query()->updateOrCreate(
                    ['slug' => Str::slug($item['name'])],
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'price_unit' => $item['unit'],
                        'description' => $item['description'],
                        'specification' => $item['specification'],
                        'is_visible' => $item['visible'] ?? true,
                        'is_featured' => $item['featured'] ?? false,
                    ],
                );

                foreach ($item['materials'] as $row) {
                    $material = $product->materials()->updateOrCreate(
                        ['name' => $row[0]],
                        ['is_active' => $row[3] ?? true],
                    );
                    $material->prices()->updateOrCreate(['price_region_id' => $desa], ['price' => $row[1]]);
                    $material->prices()->updateOrCreate(['price_region_id' => $kota], ['price' => $row[2]]);
                }
            }
        }
    }
}
