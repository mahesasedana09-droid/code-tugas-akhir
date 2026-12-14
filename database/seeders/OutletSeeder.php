<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\PriceRegion;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{
    /**
     * Tiga cabang Matsu Printing (subbab 2.2.1). Data dari mitra per 14 Desember 2026;
     * admin cabang dapat mengubahnya melalui halaman admin.
     */
    public function run(): void
    {
        $desa = PriceRegion::where('name', 'Desa')->value('id');
        $kota = PriceRegion::where('name', 'Kota')->value('id');

        // Jam operasional Central berbeda dengan Matsu Printing Sibangkaja dan Peguyangan.
        $hoursCentral = 'Sen–Jum 07.00–20.40 · Sab 07.00–18.40 · Min 08.30–20.40 WITA';
        $hours = 'Sen–Jum 08.00–20.30 · Sab 08.00–17.00 · Min 11.00–20.00 WITA';

        // [nama, alamat, wilayah harga, WhatsApp, tautan Google Maps, jam operasional, nama lama].
        // Tautan Google Maps Central dan Sibangkaja belum diterima dari mitra.
        $outlets = [
            ['Central', 'Jl. Rijasa No. 6, Sibang Kaja, Kec. Abiansemal, Kab. Badung, Bali 80352', $desa, '6287860042888', null, $hoursCentral, ['Matsu Printing Pusat']],
            ['Matsu Printing Sibangkaja', 'Jl. Rijasa I No. 11, Sibangkaja, Kec. Abiansemal, Kab. Badung, Bali 80352', $desa, '6281337746408', null, $hours, ['Matsu Printing Outlet 3']],
            ['Matsu Printing Peguyangan', 'Jl. Ahmad Yani Utara No. 543, Desa Peguyangan Kaja, Kec. Denpasar Utara, Kota Denpasar, Bali 80115', $kota, '6281904921888', 'https://maps.app.goo.gl/TF89k1VvXzrp4vuq6', $hours, []],
        ];

        foreach ($outlets as [$name, $address, $regionId, $whatsapp, $mapsUrl, $openingHours, $oldNames]) {
            // Ganti nama data contoh lama bila sudah ada di basis data.
            $outlet = Outlet::query()->whereIn('name', array_merge([$name], $oldNames))->first() ?? new Outlet;
            $outlet->fill([
                'name' => $name,
                'address' => $address,
                'price_region_id' => $regionId,
                'whatsapp' => $whatsapp,
                'maps_url' => $mapsUrl ?? $outlet->maps_url,
                'opening_hours' => $openingHours,
            ])->save();
        }
    }
}
