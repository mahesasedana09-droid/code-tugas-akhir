<?php

namespace Database\Seeders;

use App\Models\PriceRegion;
use Illuminate\Database\Seeder;

class PriceRegionSeeder extends Seeder
{
    /** Desa: Central dan Matsu Printing Sibangkaja. Kota: Matsu Printing Peguyangan. */
    public function run(): void
    {
        foreach (['Desa', 'Kota'] as $name) {
            PriceRegion::query()->firstOrCreate(['name' => $name]);
        }
    }
}
