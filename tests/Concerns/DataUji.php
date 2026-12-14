<?php

namespace Tests\Concerns;

use App\Models\Category;
use App\Models\Material;
use App\Models\Outlet;
use App\Models\PriceRegion;
use App\Models\Product;
use App\Models\User;
use Illuminate\Testing\TestResponse;

/**
 * Data uji tetap untuk pengujian Black Box.
 *
 * Data ini sengaja dibuat terpisah dari seeder agar hasil uji tidak berubah
 * ketika data contoh pada seeder diganti dengan data asli Matsu Printing.
 * Harga mengikuti harga contoh pada proposal (subbab 2.3.2), misalnya
 * Flexi 280 gr: wilayah Desa Rp28.000/m², wilayah Kota Rp25.000/m².
 */
trait DataUji
{
    public const SANDI = 'rahasia123';

    /** Harga uji: [produk => [bahan => [harga Desa, harga Kota]]]. Null = belum ada harga di wilayah itu. */
    public const HARGA = [
        'Spanduk Flexi' => ['Flexi 280 gr' => [28000, 25000], 'Flexi 340 gr' => [33000, 30000], 'Korcin' => [null, 40000]],
        'Stiker Vinyl' => ['Vinyl Glossy' => [7, 6], 'Vinyl Doff' => [8, 7]],
        'Papan Reklame' => ['Akrilik 3 mm' => [17, 15], 'ACP' => [22, 20]],
        'Kartu Nama' => ['Art Carton 260 gr' => [38000, 35000], 'Linen' => [55000, 50000]],
    ];

    protected PriceRegion $desa;

    protected PriceRegion $kota;

    protected function buatDataUji(): void
    {
        $this->desa = PriceRegion::firstOrCreate(['name' => 'Desa']);
        $this->kota = PriceRegion::firstOrCreate(['name' => 'Kota']);

        foreach ([
            ['Central', 'Jl. Rijasa No. 6, Desa Sibangkaja, Abiansemal, Badung', $this->desa, '6281111111111', 'admin@matsuprinting.id'],
            ['Matsu Printing Sibangkaja', 'Jl. Raya Sibang Kaja, Abiansemal, Badung', $this->desa, '6282222222222', 'sibangkaja@matsuprinting.id'],
            ['Matsu Printing Peguyangan', 'Jl. Ahmad Yani Utara No. 543, Denpasar Utara', $this->kota, '6283333333333', 'peguyangan@matsuprinting.id'],
        ] as [$name, $address, $region, $wa, $email]) {
            $outlet = Outlet::create([
                'name' => $name,
                'address' => $address,
                'price_region_id' => $region->id,
                'whatsapp' => $wa,
                'opening_hours' => '08.00–20.00 WITA',
            ]);
            User::create(['name' => 'Admin '.$name, 'email' => $email, 'password' => self::SANDI, 'outlet_id' => $outlet->id]);
        }

        $produk = [
            ['Spanduk', 'Spanduk Flexi', 'm2', true],
            ['Stiker', 'Stiker Vinyl', 'cm2', true],
            ['Reklame', 'Papan Reklame', 'cm2', true],
            ['Kartu Nama', 'Kartu Nama', 'box', true],
            ['Stiker', 'Stiker Transparan', 'cm2', false],
        ];

        foreach ($produk as [$kategori, $nama, $satuan, $tampil]) {
            $category = Category::firstOrCreate(['slug' => str($kategori)->slug()->value()], ['name' => $kategori]);
            $product = $category->products()->create([
                'name' => $nama,
                'slug' => str($nama)->slug()->value(),
                'price_unit' => $satuan,
                'description' => 'Deskripsi '.$nama,
                'specification' => "Cetak full color\nBahan berkualitas",
                'is_visible' => $tampil,
                'is_featured' => $tampil,
            ]);

            foreach (self::HARGA[$nama] ?? ['Bahan Uji' => [9, 8]] as $bahan => [$hargaDesa, $hargaKota]) {
                $material = $product->materials()->create(['name' => $bahan, 'is_active' => true]);
                foreach ([[$this->desa, $hargaDesa], [$this->kota, $hargaKota]] as [$region, $harga]) {
                    if ($harga !== null) {
                        $material->prices()->create(['price_region_id' => $region->id, 'price' => $harga]);
                    }
                }
            }
        }
    }

    protected function produk(string $nama): Product
    {
        return Product::where('name', $nama)->firstOrFail();
    }

    protected function bahan(string $produk, string $nama): Material
    {
        return $this->produk($produk)->materials()->where('name', $nama)->firstOrFail();
    }

    protected function cabang(string $nama): Outlet
    {
        return Outlet::where('name', $nama)->firstOrFail();
    }

    protected function admin(string $cabang): User
    {
        return User::where('outlet_id', $this->cabang($cabang)->id)->firstOrFail();
    }

    /**
     * Membuka hasil estimasi seperti pelanggan menekan tombol Hitung Estimasi.
     *
     * @param  array<string, mixed>  $isian
     */
    protected function hitungEstimasi(string $produk, string $cabang, string $bahan, array $isian): TestResponse
    {
        return $this->get(route('estimate', [
            $this->produk($produk),
            'cabang' => $this->cabang($cabang)->id,
            'bahan' => $this->bahan($produk, $bahan)->id,
        ] + $isian));
    }

    /** Total estimasi (Rp) yang tertulis pada halaman rincian estimasi. */
    protected function totalDiHalaman(TestResponse $response): int
    {
        $this->assertMatchesRegularExpression('/<span class="val">\s*Rp[\d.]+/', $response->getContent(), 'Total estimasi tidak ditemukan pada halaman.');
        preg_match('/<span class="val">\s*Rp([\d.]+)/', $response->getContent(), $m);

        return (int) str_replace('.', '', $m[1]);
    }

    /** Nomor tujuan dan isi pesan (sudah didekode) dari tombol "Pesan melalui WhatsApp". */
    protected function tautanWhatsapp(TestResponse $response): array
    {
        preg_match_all('#href="https://wa\.me/(\d+)\?text=([^"]+)"#', $response->getContent(), $semua, PREG_SET_ORDER);

        foreach ($semua as [, $nomor, $teks]) {
            $pesan = rawurldecode(html_entity_decode($teks));
            if (str_contains($pesan, 'saya ingin memesan')) {
                return ['nomor' => $nomor, 'pesan' => $pesan];
            }
        }

        $this->fail('Tombol Pesan melalui WhatsApp tidak ditemukan.');
    }
}
