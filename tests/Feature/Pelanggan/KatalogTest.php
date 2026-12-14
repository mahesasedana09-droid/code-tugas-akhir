<?php

namespace Tests\Feature\Pelanggan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box halaman pelanggan: beranda, katalog, pencarian,
 * dan detail produk (Tabel 2.2 no. 1–4, skenario UAT P-01 dan P-02).
 */
class KatalogTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
    }

    public function test_beranda_menampilkan_profil_singkat_kategori_dan_produk_unggulan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tentang Matsu Printing')
            ->assertSeeInOrder(['Kategori Produk', 'Spanduk', 'Stiker', 'Reklame', 'Kartu Nama'])
            ->assertSee('Produk Unggulan')
            ->assertSee('Spanduk Flexi')
            ->assertSee('Mulai')
            ->assertSee('Hubungi Admin');
    }

    public function test_katalog_dapat_dibuka_tanpa_akun_dan_menampilkan_harga_mulai(): void
    {
        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Spanduk Flexi')
            ->assertSee('Kartu Nama')
            ->assertSee('Rp25.000/m²', false); // harga termurah Flexi 280 gr (wilayah Kota)
    }

    public function test_p01_pencarian_menampilkan_produk_yang_sesuai_kata_kunci(): void
    {
        $this->get('/katalog?q=spanduk')
            ->assertOk()
            ->assertSee('Spanduk Flexi')
            ->assertDontSee('Stiker Vinyl')
            ->assertDontSee('Papan Reklame');
    }

    public function test_p01_filter_kategori_hanya_menampilkan_produk_kategori_tersebut(): void
    {
        $this->get('/katalog?kategori=stiker')
            ->assertOk()
            ->assertSee('Stiker Vinyl')
            ->assertDontSee('Spanduk Flexi');
    }

    public function test_pencarian_tanpa_hasil_menampilkan_pesan_dan_tombol_tanya_admin(): void
    {
        $this->get('/katalog?q=brosur')
            ->assertOk()
            ->assertSee('Produk tidak ditemukan')
            ->assertSee('Tanya Admin');
    }

    public function test_produk_yang_disembunyikan_tidak_tampil_dan_tidak_dapat_dibuka(): void
    {
        $this->get('/katalog')->assertDontSee('Stiker Transparan');
        $this->get('/produk/stiker-transparan')->assertNotFound();
    }

    public function test_p02_detail_produk_menampilkan_deskripsi_spesifikasi_bahan_dan_harga_satuan(): void
    {
        $this->get('/produk/spanduk-flexi')
            ->assertOk()
            ->assertSee('Deskripsi Spanduk Flexi')
            ->assertSee('Cetak full color')
            ->assertSee('Flexi 280 gr')
            ->assertSee('Flexi 340 gr')
            ->assertSee('Harga satuan')
            ->assertSee('Hitung Estimasi');
    }

    public function test_formulir_kartu_nama_tidak_menampilkan_kolom_panjang_dan_lebar(): void
    {
        $this->get('/produk/kartu-nama')
            ->assertOk()
            ->assertSee('Jumlah kotak')
            ->assertDontSee('name="panjang"', false)
            ->assertDontSee('name="lebar"', false);
    }

    public function test_formulir_stiker_memakai_satuan_sentimeter_dan_spanduk_memakai_meter(): void
    {
        $this->get('/produk/stiker-vinyl')->assertSee('Panjang (cm)');
        $this->get('/produk/spanduk-flexi')->assertSee('Panjang (m)');
    }
}
