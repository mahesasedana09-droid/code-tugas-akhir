<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\PriceRegion;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{
    /**
     * Tiga cabang Matsu Printing (subbab 2.2.1). Nomor WhatsApp dan jam
     * operasional masih contoh dan diganti admin cabang melalui halaman admin.
     */
    public function run(): void
    {
        $desa = PriceRegion::where('name', 'Desa')->value('id');
        $kota = PriceRegion::where('name', 'Kota')->value('id');

        $outlets = [
            ['Central', 'Jl. Rijasa No. 6, Desa Sibangkaja, Kec. Abiansemal, Kab. Badung, Bali 80352', $desa, ['Matsu Printing Pusat']],
            ['Matsu Printing Sibangkaja', 'Jl. Raya Sibang Kaja, Desa Sibangkaja, Kec. Abiansemal, Kab. Badung, Bali 80352', $desa, ['Matsu Printing Outlet 3']],
            ['Matsu Printing Peguyangan', 'Jl. Ahmad Yani Utara No. 543, Desa Peguyangan Kaja, Kec. Denpasar Utara, Kota Denpasar, Bali 80115', $kota, []],
        ];

        foreach ($outlets as [$name, $address, $regionId, $oldNames]) {
            // Ganti nama data contoh lama bila sudah ada di basis data.
            $outlet = Outlet::query()->whereIn('name', array_merge([$name], $oldNames))->first() ?? new Outlet();
            $outlet->fill([
                'name' => $name,
                'address' => $address,
                'price_region_id' => $regionId,
                'whatsapp' => $outlet->whatsapp ?: '6281234567890',
                'opening_hours' => $outlet->opening_hours ?: '08.00–20.00 WITA',
            ])->save();
        }
    }
}
