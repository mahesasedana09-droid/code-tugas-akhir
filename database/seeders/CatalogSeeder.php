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
        /*
         * Data asli Matsu Printing dari daftar harga Central (wilayah Desa), dikonfirmasi pemilik
         * pada 14 Desember 2026. Harga wilayah Kota (Matsu Printing Peguyangan) berbeda hanya pada
         * Flexy Banner (Rp28.000), Flexy Korea (Rp51.000), cutting stiker Oracal (Rp80), dan Gold (Rp90);
         * bahan lain sama dengan Desa (dikonfirmasi mitra).
         *
         * Bahan: [nama, harga Desa, harga Kota, aktif]. Produk tanpa bahan tampil di katalog
         * tanpa kalkulator estimasi (tombol Tanya Admin) karena cara hitungnya di luar
         * rumus per m², per cm², dan per kotak.
         */
        $catalog = [
            'Spanduk' => [
                'description' => 'Spanduk dan banner outdoor untuk promosi usaha, acara, sekolah, dan desa.',
                'products' => [
                    [
                        'name' => 'Spanduk Banner Outdoor',
                        'unit' => 'm2',
                        'rounding' => 0.5,
                        'featured' => true,
                        'description' => 'Spanduk dan banner cetak outdoor untuk promosi usaha, acara, dan kegiatan sekolah atau desa.',
                        'specification' => "Harga dihitung per meter persegi\nUkuran dibulatkan ke atas ke kelipatan 0,5 m\nMata ayam di setiap pojok sudah termasuk\nTambahan mata ayam Rp2.000 per titik\nJasa desain mulai Rp25.000 – Rp50.000",
                        'materials' => [
                            ['Flexy Banner', 25000, 28000],
                            ['Flexy Korea', 48000, 51000],
                            ['Cloth Banner', 65000, 65000],
                            ['Vinil Outdoor', 65000, 65000],
                            ['One Way Outdoor', 120000, 120000],
                        ],
                    ],
                ],
            ],
            'Stiker' => [
                'description' => 'Cutting stiker dan stiker cetak untuk label, kemasan, dan dekorasi.',
                'products' => [
                    [
                        'name' => 'Cutting Stiker',
                        'unit' => 'cm2',
                        'min' => 5000,
                        'featured' => true,
                        'description' => 'Stiker potong (cutting) sesuai bentuk untuk kaca, kendaraan, dan dekorasi.',
                        'specification' => "Harga dihitung per sentimeter persegi\nHarga minimal Rp5.000 per buah\nUkuran yang terlalu kecil tidak terbaca mesin cutting",
                        'materials' => [['Oracal', 65, 80], ['Gold', 75, 90]],
                    ],
                    [
                        'name' => 'Stiker Ritrama',
                        'unit' => 'cm2',
                        'min' => 5000,
                        'description' => 'Stiker cetak berbahan Ritrama untuk label, kemasan, dan dekorasi.',
                        'specification' => "Harga dihitung per sentimeter persegi\nHarga minimal Rp5.000 per buah\nContoh: 10 cm × 5 cm = 50 cm² × Rp190 = Rp9.500",
                        'materials' => [['Ritrama', 190, 190]],
                    ],
                    [
                        'name' => 'Stiker Cetak A3',
                        'unit' => 'cm2',
                        'description' => 'Stiker cetak ukuran A3 untuk label produk dan kemasan, dihitung per lembar.',
                        'specification' => "Stiker Bontak Rp6.000 per lembar A3, lebih dari 5 lembar Rp5.000 per lembar\nStiker Vinyl atau Transparan Rp10.000 per lembar A3, lebih dari 5 lembar Rp8.000 per lembar\nHarga dihitung per lembar oleh admin",
                        'materials' => [],
                    ],
                ],
            ],
            'Reklame' => [
                'description' => 'Neon box, huruf timbul, dan plang nama untuk toko, kantor, dan instansi.',
                'products' => [
                    [
                        'name' => 'Neon Box Kotak',
                        'unit' => 'cm2',
                        'rounding' => 50,
                        'featured' => true,
                        'description' => 'Neon box berbentuk kotak untuk papan nama toko dan usaha.',
                        'specification' => "Backlite Rp1.900.000 per meter persegi\nAkrilik Rp2.600.000 per meter persegi\nIsi ukuran dalam sentimeter\nUkuran dibulatkan ke atas ke kelipatan 50 cm",
                        'materials' => [['Backlite', 190, 190], ['Akrilik', 260, 260]],
                    ],
                    [
                        'name' => 'Neon Box Bulat',
                        'unit' => 'cm2',
                        'description' => 'Neon box berbentuk bulat berbahan akrilik dengan ukuran standar.',
                        'specification' => "Diameter 60 cm Rp1.600.000\nDiameter 80 cm Rp1.900.000\nDiameter 100 cm Rp2.200.000\nDiameter 120 cm Rp2.500.000",
                        'materials' => [],
                    ],
                    [
                        'name' => 'Huruf Timbul',
                        'unit' => 'cm2',
                        'description' => 'Huruf timbul untuk nama toko, kantor, dan instansi.',
                        'specification' => "Dihitung per sentimeter tinggi huruf\nDengan lampu Rp14.000 per cm\nTanpa lampu mulai Rp10.000 per cm\nBelum termasuk pengecatan",
                        'materials' => [],
                    ],
                    [
                        'name' => 'Plang Nama',
                        'unit' => 'cm2',
                        'description' => 'Plang nama berbahan plat lengkap dengan tiang.',
                        'specification' => "Ukuran standar 60 × 90 cm Rp750.000 sudah termasuk tiang\nUkuran lebih besar bertambah bertahap Rp150.000",
                        'materials' => [],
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
                        'description' => 'Kartu nama cetak satu atau dua sisi untuk pribadi dan usaha.',
                        'specification' => "Harga dihitung per kotak\nIsi 100 lembar per kotak\nTersedia cetak 1 sisi dan 2 sisi\nBisa memakai desain sendiri atau jasa desain",
                        'materials' => [
                            ['1 Sisi Tanpa Desain', 45000, 45000],
                            ['2 Sisi Tanpa Desain', 50000, 50000],
                            ['1 Sisi + Desain', 55000, 55000],
                            ['2 Sisi + Desain', 65000, 65000],
                        ],
                    ],
                ],
            ],
        ];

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
                        'size_rounding' => $item['rounding'] ?? null,
                        'min_unit_price' => $item['min'] ?? null,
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
