<?php

namespace Tests\Feature\Pelanggan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box fitur estimasi harga dan pesan WhatsApp
 * (Tabel 2.2 no. 5–6, skenario UAT P-03, P-04, P-05, Gambar 2.12).
 */
class EstimasiHargaTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
    }

    public function test_p03_harga_satuan_menyesuaikan_wilayah_harga_cabang_yang_dipilih(): void
    {
        $kota = $this->hitungEstimasi('Spanduk Flexi', 'Matsu Printing Peguyangan', 'Flexi 280 gr', ['panjang' => 3, 'lebar' => 1, 'jumlah' => 2]);
        $desa = $this->hitungEstimasi('Spanduk Flexi', 'Central', 'Flexi 280 gr', ['panjang' => 3, 'lebar' => 1, 'jumlah' => 2]);

        $kota->assertOk()->assertSee('Rp25.000/m²', false);
        $desa->assertOk()->assertSee('Rp28.000/m²', false);
        $this->assertSame(150000, $this->totalDiHalaman($kota));
        $this->assertSame(168000, $this->totalDiHalaman($desa));
    }

    public function test_p03_cabang_dengan_wilayah_harga_sama_menghasilkan_estimasi_sama(): void
    {
        $central = $this->hitungEstimasi('Stiker Vinyl', 'Central', 'Vinyl Doff', ['panjang' => 10, 'lebar' => 5, 'jumlah' => 10]);
        $sibangkaja = $this->hitungEstimasi('Stiker Vinyl', 'Matsu Printing Sibangkaja', 'Vinyl Doff', ['panjang' => 10, 'lebar' => 5, 'jumlah' => 10]);

        $this->assertSame($this->totalDiHalaman($central), $this->totalDiHalaman($sibangkaja));
    }

    public function test_p04_rincian_estimasi_produk_berbasis_luas_lengkap(): void
    {
        $this->hitungEstimasi('Spanduk Flexi', 'Matsu Printing Peguyangan', 'Flexi 280 gr', ['panjang' => 3, 'lebar' => 1, 'jumlah' => 2])
            ->assertOk()
            ->assertSee('Rincian Estimasi')
            ->assertSeeInOrder(['Cabang', 'Matsu Printing Peguyangan'])
            ->assertSeeInOrder(['Ukuran', '3 m × 1 m'], false)
            ->assertSeeInOrder(['Luas (L = p × l)', '3 m²'], false)
            ->assertSeeInOrder(['Harga bahan', 'Rp25.000/m²'], false)
            ->assertSeeInOrder(['Jumlah', '2 lembar'])
            ->assertSeeInOrder(['Perhitungan', '3 × 25.000 × 2'], false)
            ->assertSeeInOrder(['Estimasi harga', 'Rp150.000'])
            ->assertSee('Harga akhir');
    }

    public function test_p04_rincian_estimasi_kartu_nama_per_kotak(): void
    {
        $response = $this->hitungEstimasi('Kartu Nama', 'Central', 'Art Carton 260 gr', ['jumlah' => 3])
            ->assertOk()
            ->assertSeeInOrder(['Harga per kotak', 'Rp38.000'])
            ->assertSeeInOrder(['Jumlah kotak', '3 kotak'])
            ->assertDontSee('Luas (L = p × l)', false);

        $this->assertSame(114000, $this->totalDiHalaman($response));
    }

    public function test_desimal_dengan_koma_diterima(): void
    {
        $response = $this->hitungEstimasi('Spanduk Flexi', 'Matsu Printing Peguyangan', 'Flexi 280 gr', ['panjang' => '2,5', 'lebar' => '1', 'jumlah' => 1]);

        $response->assertOk()->assertSee('2,5 m × 1 m', false);
        $this->assertSame(62500, $this->totalDiHalaman($response));
    }

    public static function masukanTidakValid(): array
    {
        return [
            'panjang kosong' => ['panjang', '', 'Wajib diisi'],
            'panjang nol' => ['panjang', '0', 'Harus lebih dari 0'],
            'panjang negatif' => ['panjang', '-2', 'Harus lebih dari 0'],
            'panjang bukan angka' => ['panjang', 'abc', 'Harus berupa angka'],
            'lebar kosong' => ['lebar', '', 'Wajib diisi'],
            'lebar nol' => ['lebar', '0', 'Harus lebih dari 0'],
            'lebar negatif' => ['lebar', '-1', 'Harus lebih dari 0'],
            'lebar bukan angka' => ['lebar', 'satu', 'Harus berupa angka'],
            'jumlah kosong' => ['jumlah', '', 'Wajib diisi'],
            'jumlah nol' => ['jumlah', '0', 'Jumlah harus angka lebih dari 0'],
            'jumlah negatif' => ['jumlah', '-3', 'Jumlah harus angka lebih dari 0'],
            'jumlah bukan angka' => ['jumlah', 'dua', 'Jumlah harus angka bulat lebih dari 0'],
            'jumlah pecahan' => ['jumlah', '1,5', 'Jumlah harus angka bulat lebih dari 0'],
        ];
    }

    #[DataProvider('masukanTidakValid')]
    public function test_masukan_tidak_valid_ditolak_dengan_pesan_di_bawah_kolom(string $kolom, string $nilai, string $pesan): void
    {
        $isian = array_merge(['panjang' => '3', 'lebar' => '1', 'jumlah' => '2'], [$kolom => $nilai]);
        $produk = $this->produk('Spanduk Flexi');

        $this->hitungEstimasi('Spanduk Flexi', 'Central', 'Flexi 280 gr', $isian)
            ->assertRedirect(route('product', $produk))
            ->assertSessionHasErrors([$kolom => $pesan]);

        // Pesan kesalahan tampil di halaman detail produk, tanpa hasil perhitungan.
        $this->followingRedirects()
            ->get(route('estimate', [$produk, 'cabang' => $this->cabang('Central')->id, 'bahan' => $this->bahan('Spanduk Flexi', 'Flexi 280 gr')->id] + $isian))
            ->assertSee($pesan)
            ->assertDontSee('Rincian Estimasi');
    }

    public function test_cabang_wajib_dipilih(): void
    {
        $produk = $this->produk('Kartu Nama');

        $this->get(route('estimate', [$produk, 'bahan' => $this->bahan('Kartu Nama', 'Linen')->id, 'jumlah' => 1]))
            ->assertRedirect(route('product', $produk))
            ->assertSessionHasErrors(['cabang' => 'Pilih cabang terlebih dahulu']);
    }

    public function test_bahan_yang_belum_memiliki_harga_di_wilayah_cabang_ditolak(): void
    {
        // Korcin hanya memiliki harga wilayah Kota.
        $this->hitungEstimasi('Spanduk Flexi', 'Central', 'Korcin', ['panjang' => 2, 'lebar' => 1, 'jumlah' => 1])
            ->assertSessionHasErrors(['bahan' => 'Bahan ini belum tersedia di Central']);

        $response = $this->hitungEstimasi('Spanduk Flexi', 'Matsu Printing Peguyangan', 'Korcin', ['panjang' => 2, 'lebar' => 1, 'jumlah' => 1])->assertOk();
        $this->assertSame(80000, $this->totalDiHalaman($response));
    }

    public function test_bahan_dari_produk_lain_atau_nonaktif_ditolak(): void
    {
        $bahanStiker = $this->bahan('Stiker Vinyl', 'Vinyl Doff');
        $this->get(route('estimate', [$this->produk('Spanduk Flexi'), 'cabang' => $this->cabang('Central')->id, 'bahan' => $bahanStiker->id, 'panjang' => 1, 'lebar' => 1, 'jumlah' => 1]))
            ->assertSessionHasErrors(['bahan' => 'Bahan tidak tersedia']);

        $this->bahan('Spanduk Flexi', 'Flexi 340 gr')->update(['is_active' => false]);
        $this->hitungEstimasi('Spanduk Flexi', 'Central', 'Flexi 340 gr', ['panjang' => 1, 'lebar' => 1, 'jumlah' => 1])
            ->assertSessionHasErrors('bahan');
    }

    public function test_p05_tombol_whatsapp_mengarah_ke_nomor_cabang_yang_dipilih_dengan_rincian_estimasi(): void
    {
        $response = $this->hitungEstimasi('Spanduk Flexi', 'Matsu Printing Peguyangan', 'Flexi 280 gr', ['panjang' => 3, 'lebar' => 1, 'jumlah' => 2])
            ->assertSee('Pesan melalui WhatsApp');

        $wa = $this->tautanWhatsapp($response);

        $this->assertSame('6283333333333', $wa['nomor']);
        foreach ([
            'Cabang: Matsu Printing Peguyangan',
            'Produk: Spanduk Flexi',
            'Bahan: Flexi 280 gr',
            'Ukuran: 3 m × 1 m (3 m²)',
            'Jumlah: 2 lembar',
            'Estimasi harga: Rp150.000',
        ] as $baris) {
            $this->assertStringContainsString($baris, $wa['pesan']);
        }
    }

    public function test_p05_pesan_whatsapp_kartu_nama_ke_cabang_desa(): void
    {
        $wa = $this->tautanWhatsapp($this->hitungEstimasi('Kartu Nama', 'Matsu Printing Sibangkaja', 'Linen', ['jumlah' => 2]));

        $this->assertSame('6282222222222', $wa['nomor']);
        $this->assertStringContainsString('Jumlah: 2 kotak', $wa['pesan']);
        $this->assertStringContainsString('Estimasi harga: Rp110.000', $wa['pesan']);
    }

    public function test_tombol_ubah_ukuran_mengembalikan_isian_sebelumnya(): void
    {
        $response = $this->hitungEstimasi('Spanduk Flexi', 'Central', 'Flexi 280 gr', ['panjang' => 3, 'lebar' => 1, 'jumlah' => 2])
            ->assertSee('Ubah Ukuran');

        preg_match('#href="([^"]+)"[^>]*>Ubah Ukuran#', $response->getContent(), $m);
        $this->get(html_entity_decode($m[1]))
            ->assertOk()
            ->assertSee('value="3"', false)
            ->assertSee('value="2"', false);
    }
}
