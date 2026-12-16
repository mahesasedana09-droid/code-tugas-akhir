<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal. Nama bahan, harga, alamat, dan nomor WhatsApp masih data contoh
     * sesuai rancangan antarmuka, dan diganti melalui halaman admin.
     */
    public function run(): void
    {
        $this->call([
            PriceRegionSeeder::class,
            OutletSeeder::class,
            AdminSeeder::class,
            CatalogSeeder::class,
            ProductImageSeeder::class,
        ]);
    }
}
