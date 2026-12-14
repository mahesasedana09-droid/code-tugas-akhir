<?php

namespace Tests\Feature\Pelanggan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box halaman Cabang (Tabel 2.2 no. 7, Gambar 2.13 b).
 */
class CabangTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
    }

    public function test_halaman_cabang_menampilkan_ketiga_cabang_dengan_alamat_jam_dan_kontak(): void
    {
        $response = $this->get('/cabang')->assertOk();

        foreach (['Central', 'Matsu Printing Sibangkaja', 'Matsu Printing Peguyangan'] as $nama) {
            $cabang = $this->cabang($nama);
            $response->assertSee($nama)
                ->assertSee($cabang->address)
                ->assertSee('https://wa.me/'.$cabang->whatsapp, false);
        }

        $response->assertSee('08.00–20.00 WITA')->assertSee('Petunjuk Arah');
    }

    public function test_halaman_cabang_menampilkan_peta_lokasi_google_maps(): void
    {
        $this->get('/cabang')
            ->assertOk()
            ->assertSee('<iframe src="https://maps.google.com/maps?q=', false)
            ->assertSee('output=embed', false)
            ->assertSee('Lihat peta');
    }

    public function test_titik_peta_memakai_koordinat_dari_tautan_google_maps_bila_ada(): void
    {
        $this->cabang('Matsu Printing Peguyangan')->update([
            'maps_url' => 'https://www.google.com/maps/place/Matsu+Printing/@-8.6123,115.2101,17z/data=!3m1!4b1!3d-8.6125!4d115.2105',
        ]);

        $this->get('/cabang')->assertSee('q=-8.6125%2C115.2105', false);
    }

    public function test_tombol_petunjuk_arah_memakai_tautan_google_maps_cabang(): void
    {
        $this->cabang('Central')->update(['maps_url' => 'https://maps.app.goo.gl/contoh123']);

        $this->get('/cabang')->assertSee('href="https://maps.app.goo.gl/contoh123"', false);
    }

    public function test_alamat_lama_outlet_dialihkan_ke_cabang(): void
    {
        $this->get('/outlet')->assertRedirect('/cabang');
    }
}
