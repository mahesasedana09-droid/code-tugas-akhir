<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Indikator keberhasilan no. 2 (Tabel 2.6): hasil estimasi sistem sama dengan
 * perhitungan manual (selisih Rp0) pada 40 kasus uji, yaitu 5 kasus untuk setiap
 * produk (spanduk, stiker, reklame, kartu nama) pada wilayah harga Desa dan Kota.
 *
 * Kolom "manual" ditulis tangan dari perhitungan manual, bukan dihitung oleh kode,
 * sehingga tes ini benar-benar membandingkan sistem dengan perhitungan manual.
 * Saat data harga asli sudah diterima, ganti harga pada DataUji::HARGA dan kolom
 * "manual" dengan hasil hitung manual admin pada saat pengujian.
 *
 * Rumus (subbab 2.3.2): L = p × l, E = L × Hb × q, kartu nama E = k × Hk.
 */
class KetepatanEstimasiTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
    }

    /**
     * [produk, cabang, bahan, panjang, lebar, jumlah, hasil hitung manual (Rp)].
     * Panjang dan lebar ditulis seperti diketik pelanggan (desimal memakai koma).
     */
    public static function kasus(): array
    {
        $c = 'Central';
        $s = 'Matsu Printing Sibangkaja';
        $p = 'Matsu Printing Peguyangan';

        $daftar = [
            // Spanduk, per m² — Desa (Flexi 280 gr Rp28.000, Flexi 340 gr Rp33.000)
            ['Spanduk Flexi', $c, 'Flexi 280 gr', '3', '1', 2, 168000],       // 3 × 28.000 × 2
            ['Spanduk Flexi', $s, 'Flexi 340 gr', '2', '1', 1, 66000],        // 2 × 33.000 × 1
            ['Spanduk Flexi', $c, 'Flexi 280 gr', '1,5', '1', 4, 168000],     // 1,5 × 28.000 × 4
            ['Spanduk Flexi', $s, 'Flexi 340 gr', '4', '2', 1, 264000],       // 8 × 33.000 × 1
            ['Spanduk Flexi', $c, 'Flexi 280 gr', '2,5', '1,5', 3, 315000],   // 3,75 × 28.000 × 3
            // Spanduk, per m² — Kota (Flexi 280 gr Rp25.000, Flexi 340 gr Rp30.000)
            ['Spanduk Flexi', $p, 'Flexi 280 gr', '3', '1', 2, 150000],       // 3 × 25.000 × 2
            ['Spanduk Flexi', $p, 'Flexi 340 gr', '2', '1', 1, 60000],        // 2 × 30.000 × 1
            ['Spanduk Flexi', $p, 'Flexi 280 gr', '1,5', '1', 4, 150000],     // 1,5 × 25.000 × 4
            ['Spanduk Flexi', $p, 'Flexi 340 gr', '4', '2', 1, 240000],       // 8 × 30.000 × 1
            ['Spanduk Flexi', $p, 'Flexi 280 gr', '2,5', '1,5', 3, 281250],   // 3,75 × 25.000 × 3

            // Stiker, per cm² — Desa (Vinyl Glossy Rp7, Vinyl Doff Rp8)
            ['Stiker Vinyl', $c, 'Vinyl Glossy', '10', '5', 50, 17500],       // 50 × 7 × 50
            ['Stiker Vinyl', $s, 'Vinyl Doff', '5', '5', 100, 20000],         // 25 × 8 × 100
            ['Stiker Vinyl', $c, 'Vinyl Glossy', '7,5', '4', 20, 4200],       // 30 × 7 × 20
            ['Stiker Vinyl', $s, 'Vinyl Doff', '30', '20', 2, 9600],          // 600 × 8 × 2
            ['Stiker Vinyl', $c, 'Vinyl Glossy', '12,5', '8', 10, 7000],      // 100 × 7 × 10
            // Stiker, per cm² — Kota (Vinyl Glossy Rp6, Vinyl Doff Rp7)
            ['Stiker Vinyl', $p, 'Vinyl Glossy', '10', '5', 50, 15000],       // 50 × 6 × 50
            ['Stiker Vinyl', $p, 'Vinyl Doff', '5', '5', 100, 17500],         // 25 × 7 × 100
            ['Stiker Vinyl', $p, 'Vinyl Glossy', '7,5', '4', 20, 3600],       // 30 × 6 × 20
            ['Stiker Vinyl', $p, 'Vinyl Doff', '30', '20', 2, 8400],          // 600 × 7 × 2
            ['Stiker Vinyl', $p, 'Vinyl Glossy', '12,5', '8', 10, 6000],      // 100 × 6 × 10

            // Reklame, per cm² — Desa (Akrilik 3 mm Rp17, ACP Rp22)
            ['Papan Reklame', $c, 'Akrilik 3 mm', '100', '50', 1, 85000],     // 5.000 × 17 × 1
            ['Papan Reklame', $s, 'ACP', '120', '60', 1, 158400],             // 7.200 × 22 × 1
            ['Papan Reklame', $c, 'Akrilik 3 mm', '80', '40', 2, 108800],     // 3.200 × 17 × 2
            ['Papan Reklame', $s, 'ACP', '200', '100', 1, 440000],            // 20.000 × 22 × 1
            ['Papan Reklame', $c, 'Akrilik 3 mm', '60,5', '30', 3, 92565],    // 1.815 × 17 × 3
            // Reklame, per cm² — Kota (Akrilik 3 mm Rp15, ACP Rp20)
            ['Papan Reklame', $p, 'Akrilik 3 mm', '100', '50', 1, 75000],     // 5.000 × 15 × 1
            ['Papan Reklame', $p, 'ACP', '120', '60', 1, 144000],             // 7.200 × 20 × 1
            ['Papan Reklame', $p, 'Akrilik 3 mm', '80', '40', 2, 96000],      // 3.200 × 15 × 2
            ['Papan Reklame', $p, 'ACP', '200', '100', 1, 400000],            // 20.000 × 20 × 1
            ['Papan Reklame', $p, 'Akrilik 3 mm', '60,5', '30', 3, 81675],    // 1.815 × 15 × 3

            // Kartu nama, per kotak — Desa (Art Carton 260 gr Rp38.000, Linen Rp55.000)
            ['Kartu Nama', $c, 'Art Carton 260 gr', null, null, 1, 38000],    // 1 × 38.000
            ['Kartu Nama', $s, 'Art Carton 260 gr', null, null, 3, 114000],   // 3 × 38.000
            ['Kartu Nama', $c, 'Linen', null, null, 2, 110000],               // 2 × 55.000
            ['Kartu Nama', $s, 'Art Carton 260 gr', null, null, 5, 190000],   // 5 × 38.000
            ['Kartu Nama', $c, 'Linen', null, null, 10, 550000],              // 10 × 55.000
            // Kartu nama, per kotak — Kota (Art Carton 260 gr Rp35.000, Linen Rp50.000)
            ['Kartu Nama', $p, 'Art Carton 260 gr', null, null, 1, 35000],    // 1 × 35.000
            ['Kartu Nama', $p, 'Art Carton 260 gr', null, null, 3, 105000],   // 3 × 35.000
            ['Kartu Nama', $p, 'Linen', null, null, 2, 100000],               // 2 × 50.000
            ['Kartu Nama', $p, 'Art Carton 260 gr', null, null, 5, 175000],   // 5 × 35.000
            ['Kartu Nama', $p, 'Linen', null, null, 10, 500000],              // 10 × 50.000
        ];

        $hasil = [];
        foreach ($daftar as $i => $k) {
            $ukuran = $k[3] === null ? $k[5].' kotak' : $k[3].' × '.$k[4].' × '.$k[5];
            $wilayah = $k[1] === $p ? 'Kota' : 'Desa';
            $hasil[sprintf('K%02d %s, %s (%s), %s', $i + 1, $k[0], $k[1], $wilayah, $ukuran)] = $k;
        }

        return $hasil;
    }

    #[DataProvider('kasus')]
    public function test_hasil_estimasi_sama_dengan_perhitungan_manual(
        string $produk, string $cabang, string $bahan, ?string $panjang, ?string $lebar, int $jumlah, int $manual,
    ): void {
        $isian = ['jumlah' => $jumlah] + ($panjang === null ? [] : ['panjang' => $panjang, 'lebar' => $lebar]);

        $response = $this->hitungEstimasi($produk, $cabang, $bahan, $isian)->assertOk();

        $this->assertSame($manual, $this->totalDiHalaman($response), 'Selisih dengan perhitungan manual harus Rp0.');
    }

    public function test_jumlah_kasus_uji_memenuhi_indikator_40_kasus(): void
    {
        $kasus = self::kasus();
        $this->assertCount(40, $kasus);

        // 5 kasus untuk setiap produk pada setiap wilayah harga.
        $perKelompok = collect($kasus)->countBy(fn ($k) => $k[0].'|'.($k[1] === 'Matsu Printing Peguyangan' ? 'Kota' : 'Desa'));
        $this->assertCount(8, $perKelompok);
        $this->assertTrue($perKelompok->every(fn ($n) => $n === 5));
    }
}
