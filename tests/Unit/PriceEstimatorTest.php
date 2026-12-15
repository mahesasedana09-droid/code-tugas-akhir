<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Services\PriceEstimator;
use Tests\TestCase;

/**
 * Pengujian unit rumus estimasi harga (subbab 2.3.2):
 * L = p × l (2.1), E = L × Hb × q (2.2), E = k × Hk (2.3).
 */
class PriceEstimatorTest extends TestCase
{
    private PriceEstimator $estimator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->estimator = new PriceEstimator;
    }

    public function test_luas_cetakan_persamaan_2_1(): void
    {
        $this->assertSame(3.0, $this->estimator->area(3, 1));
        $this->assertSame(3.75, $this->estimator->area(2.5, 1.5));
        $this->assertSame(50.0, $this->estimator->area(10, 5));
    }

    public function test_estimasi_produk_berbasis_luas_persamaan_2_2(): void
    {
        $spanduk = new Product(['price_unit' => 'm2']);
        $stiker = new Product(['price_unit' => 'cm2']);

        $this->assertEquals(150000, $this->estimator->calculate($spanduk, 25000, 2, 3, 1));  // contoh proposal, wilayah Kota
        $this->assertEquals(168000, $this->estimator->calculate($spanduk, 28000, 2, 3, 1));  // contoh proposal, wilayah Desa
        $this->assertEquals(17500, $this->estimator->calculate($stiker, 7, 50, 10, 5));
    }

    public function test_estimasi_kartu_nama_persamaan_2_3_mengabaikan_ukuran(): void
    {
        $kartuNama = new Product(['price_unit' => 'box']);

        $this->assertEquals(114000, $this->estimator->calculate($kartuNama, 38000, 3));
        $this->assertEquals(114000, $this->estimator->calculate($kartuNama, 38000, 3, 9, 5.5));
    }

    public function test_hasil_estimasi_dibulatkan_ke_rupiah_terdekat(): void
    {
        $stiker = new Product(['price_unit' => 'cm2']);

        // 3,3 × 3,3 = 10,89 cm² × Rp7 × 1 = Rp76,23 → Rp76
        $this->assertEquals(76, $this->estimator->calculate($stiker, 7, 1, 3.3, 3.3));
    }

    public function test_pembulatan_ukuran_ke_atas_ke_kelipatan_produk(): void
    {
        $spanduk = new Product(['price_unit' => 'm2', 'size_rounding' => 0.5]);

        $this->assertSame(2.5, $spanduk->roundSize(2.3));
        $this->assertSame(1.0, $spanduk->roundSize(0.8));
        $this->assertSame(1.5, $spanduk->roundSize(1.5));   // sudah kelipatan, tidak berubah
        $this->assertSame(3.0, $spanduk->roundSize(3));
        $this->assertSame(0.5, $spanduk->roundSize(0.01));

        // Contoh pemilik: 2,3 m × 0,8 m dihitung 2,5 m × 1 m.
        $this->assertEquals(62500, $this->estimator->calculate($spanduk, 25000, 1, 2.3, 0.8));

        $tanpa = new Product(['price_unit' => 'm2']);
        $this->assertSame(2.3, $tanpa->roundSize(2.3));
        $this->assertEquals(46000, $this->estimator->calculate($tanpa, 25000, 1, 2.3, 0.8));
    }

    public function test_satuan_jumlah_mengikuti_satuan_harga_produk(): void
    {
        $this->assertSame('lembar', $this->estimator->quantityUnit(new Product(['price_unit' => 'm2'])));
        $this->assertSame('buah', $this->estimator->quantityUnit(new Product(['price_unit' => 'cm2'])));
        $this->assertSame('kotak', $this->estimator->quantityUnit(new Product(['price_unit' => 'box'])));
    }
}
