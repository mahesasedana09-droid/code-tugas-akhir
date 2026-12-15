<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box kelola cabang dan kontak (Tabel 2.2 no. 13, skenario UAT A-05, Gambar 2.20).
 */
class CabangKontakTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
    }

    private function isian(array $ubah = []): array
    {
        return array_merge([
            'name' => 'Matsu Printing Peguyangan',
            'address' => 'Jl. Ahmad Yani Utara No. 600, Peguyangan Kaja, Denpasar Utara',
            'whatsapp' => '6289999999999',
            'maps_url' => 'https://maps.app.goo.gl/peguyangan',
            'opening_hours' => '08.00–21.00 WITA',
        ], $ubah);
    }

    public function test_halaman_cabang_admin_menampilkan_semua_cabang_dan_formulir_cabang_sendiri(): void
    {
        $this->actingAs($this->admin('Matsu Printing Peguyangan'))
            ->get('/admin/cabang')
            ->assertOk()
            ->assertSee('Central')
            ->assertSee('Matsu Printing Sibangkaja')
            ->assertSee('Ubah data Matsu Printing Peguyangan');
    }

    public function test_a05_ubah_alamat_jam_dan_whatsapp_tampil_di_halaman_cabang(): void
    {
        $cabang = $this->cabang('Matsu Printing Peguyangan');

        $this->actingAs($this->admin('Matsu Printing Peguyangan'))
            ->put('/admin/cabang/'.$cabang->id, $this->isian())
            ->assertRedirect('/admin/cabang')
            ->assertSessionHas('success', 'Data cabang berhasil diperbarui');

        $this->get('/cabang')
            ->assertSee('Jl. Ahmad Yani Utara No. 600, Peguyangan Kaja, Denpasar Utara')
            ->assertSee('08.00–21.00 WITA')
            ->assertSee('https://wa.me/6289999999999', false)
            ->assertSee('https://maps.app.goo.gl/peguyangan', false);
    }

    public function test_a05_tombol_pesan_whatsapp_mengarah_ke_nomor_baru(): void
    {
        $cabang = $this->cabang('Matsu Printing Peguyangan');
        $this->actingAs($this->admin('Matsu Printing Peguyangan'))->put('/admin/cabang/'.$cabang->id, $this->isian());

        $wa = $this->tautanWhatsapp($this->hitungEstimasi('Kartu Nama', 'Matsu Printing Peguyangan', 'Linen', ['jumlah' => 1]));
        $this->assertSame('6289999999999', $wa['nomor']);
    }

    public function test_nomor_whatsapp_08_diubah_otomatis_ke_format_62(): void
    {
        $cabang = $this->cabang('Central');

        $this->actingAs($this->admin('Central'))
            ->put('/admin/cabang/'.$cabang->id, $this->isian(['name' => 'Central', 'whatsapp' => '0812-3456-7890']));

        $this->assertSame('6281234567890', $cabang->fresh()->whatsapp);
    }

    public function test_nomor_whatsapp_tidak_valid_ditolak(): void
    {
        $cabang = $this->cabang('Central');

        $this->actingAs($this->admin('Central'))
            ->put('/admin/cabang/'.$cabang->id, $this->isian(['name' => 'Central', 'whatsapp' => '12345']))
            ->assertSessionHasErrors(['whatsapp' => 'Nomor WhatsApp harus diawali 62 dan berisi 10–15 digit.']);

        $this->assertSame('6281111111111', $cabang->fresh()->whatsapp);
    }

    public function test_admin_tidak_dapat_mengubah_data_cabang_lain(): void
    {
        $central = $this->cabang('Central');

        $this->actingAs($this->admin('Matsu Printing Peguyangan'))
            ->put('/admin/cabang/'.$central->id, $this->isian(['name' => 'Central diubah']))
            ->assertForbidden()
            ->assertSee('Akses ditolak')
            ->assertSee('Anda hanya dapat mengubah data cabang Anda sendiri.');

        $this->assertSame('Central', $central->fresh()->name);
    }
}
