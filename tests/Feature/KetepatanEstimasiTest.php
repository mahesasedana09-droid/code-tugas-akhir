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
 * Tes ini memakai data asli Matsu Printing dari seeder (daftar harga Central,
 * dikonfirmasi pemilik 14 Desember 2026), termasuk ketentuan pembulatan ukuran
 * spanduk dan neon box ke kelipatan 0,5 m. Kolom "manual" ditulis tangan dari
 * perhitungan manual, bukan dihitung oleh kode.
 *
 * Harga wilayah Kota berbeda dari Desa hanya pada Flexy Banner, Flexy Korea, dan
 * cutting stiker (Oracal, Gold); neon box dan kartu nama sama di kedua wilayah
 * (dikonfirmasi mitra). Bila harga berubah, ubah CatalogSeeder dan kolom "manual".
 *
 * Rumus (subbab 2.3.2): L = p × l, E = L × Hb × q, kartu nama E = k × Hk.
 */
class KetepatanEstimasiTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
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

        $spanduk = 'Spanduk Banner Outdoor';
        $stiker = 'Cutting Stiker';
        $neon = 'Neon Box Kotak';
        $kartu = 'Kartu Nama';

        $daftar = [
            // Spanduk per m², ukuran dibulatkan ke atas ke kelipatan 0,5 m — Desa
            [$spanduk, $c, 'Flexy Banner', '3', '1', 2, 150000],          // 3 × 25.000 × 2
            [$spanduk, $s, 'Flexy Korea', '2', '1', 1, 96000],            // 2 × 48.000 × 1
            [$spanduk, $c, 'Flexy Banner', '2,3', '0,8', 1, 62500],       // dihitung 2,5 × 1 = 2,5 × 25.000
            [$spanduk, $s, 'Cloth Banner', '1,2', '0,7', 3, 292500],      // dihitung 1,5 × 1 = 1,5 × 65.000 × 3
            [$spanduk, $c, 'One Way Outdoor', '4', '2', 1, 960000],       // 8 × 120.000 × 1
            // Spanduk — Kota (Flexy Banner Rp28.000, Flexy Korea Rp51.000)
            [$spanduk, $p, 'Flexy Banner', '3', '1', 2, 168000],          // 3 × 28.000 × 2
            [$spanduk, $p, 'Flexy Korea', '2', '1', 1, 102000],           // 2 × 51.000 × 1
            [$spanduk, $p, 'Flexy Banner', '2,3', '0,8', 1, 70000],       // dihitung 2,5 × 1 = 2,5 × 28.000
            [$spanduk, $p, 'Cloth Banner', '1,2', '0,7', 3, 292500],      // harga Kota sama dengan Desa
            [$spanduk, $p, 'One Way Outdoor', '4', '2', 1, 960000],       // harga Kota sama dengan Desa

            // Cutting stiker per cm², minimal Rp5.000 per buah — Desa (Oracal Rp65, Gold Rp75)
            [$stiker, $c, 'Oracal', '10', '10', 10, 65000],               // 100 × 65 × 10
            [$stiker, $s, 'Gold', '10', '8', 5, 30000],                   // 80 × 75 × 5
            [$stiker, $c, 'Oracal', '12,5', '8', 20, 130000],             // 100 × 65 × 20
            [$stiker, $s, 'Gold', '20', '15', 2, 45000],                  // 300 × 75 × 2
            [$stiker, $c, 'Oracal', '30', '20', 1, 39000],                // 600 × 65 × 1
            // Cutting stiker — Kota (Oracal Rp80, Gold Rp90)
            [$stiker, $p, 'Oracal', '10', '10', 10, 80000],               // 100 × 80 × 10
            [$stiker, $p, 'Gold', '10', '8', 5, 36000],                   // 80 × 90 × 5
            [$stiker, $p, 'Oracal', '12,5', '8', 20, 160000],             // 100 × 80 × 20
            [$stiker, $p, 'Gold', '20', '15', 2, 54000],                  // 300 × 90 × 2
            [$stiker, $p, 'Oracal', '30', '20', 1, 48000],                // 600 × 80 × 1

            // Neon box kotak per cm² (Backlite Rp190 = Rp1,9 juta/m², Akrilik Rp260 = Rp2,6 juta/m²),
            // ukuran dibulatkan ke atas ke kelipatan 50 cm — Desa
            [$neon, $c, 'Backlite', '100', '50', 1, 950000],              // 5.000 × 190
            [$neon, $s, 'Akrilik', '100', '100', 1, 2600000],             // 10.000 × 260
            [$neon, $c, 'Backlite', '120', '70', 1, 2850000],             // contoh pemilik: dihitung 150 × 100
            [$neon, $s, 'Akrilik', '80', '60', 1, 2600000],               // dihitung 100 × 100
            [$neon, $c, 'Backlite', '200', '100', 2, 7600000],            // 20.000 × 190 × 2
            // Neon box kotak — Kota
            [$neon, $p, 'Backlite', '100', '50', 1, 950000],
            [$neon, $p, 'Akrilik', '100', '100', 1, 2600000],
            [$neon, $p, 'Backlite', '120', '70', 1, 2850000],
            [$neon, $p, 'Akrilik', '80', '60', 1, 2600000],
            [$neon, $p, 'Backlite', '200', '100', 2, 7600000],

            // Kartu nama per kotak — Desa
            [$kartu, $c, '1 Sisi Tanpa Desain', null, null, 1, 45000],    // 1 × 45.000
            [$kartu, $s, '2 Sisi Tanpa Desain', null, null, 3, 150000],   // 3 × 50.000
            [$kartu, $c, '1 Sisi + Desain', null, null, 2, 110000],       // 2 × 55.000
            [$kartu, $s, '2 Sisi + Desain', null, null, 5, 325000],       // 5 × 65.000
            [$kartu, $c, '1 Sisi Tanpa Desain', null, null, 10, 450000],  // 10 × 45.000
            // Kartu nama — Kota
            [$kartu, $p, '1 Sisi Tanpa Desain', null, null, 1, 45000],
            [$kartu, $p, '2 Sisi Tanpa Desain', null, null, 3, 150000],
            [$kartu, $p, '1 Sisi + Desain', null, null, 2, 110000],
            [$kartu, $p, '2 Sisi + Desain', null, null, 5, 325000],
            [$kartu, $p, '1 Sisi Tanpa Desain', null, null, 10, 450000],
        ];

        $hasil = [];
        foreach ($daftar as $i => $k) {
            $ukuran = $k[3] === null ? $k[5].' kotak' : $k[3].' × '.$k[4].' × '.$k[5];
            $wilayah = $k[1] === $p ? 'Kota' : 'Desa';
            $hasil[sprintf('K%02d %s, %s (%s), %s %s', $i + 1, $k[0], $k[1], $wilayah, $k[2], $ukuran)] = $k;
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
