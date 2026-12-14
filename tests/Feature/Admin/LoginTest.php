<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box login, logout, dan dasbor admin cabang
 * (Tabel 2.2 no. 8–9, skenario UAT A-01, Gambar 2.14–2.15).
 */
class LoginTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
    }

    public function test_halaman_login_dapat_dibuka(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('name="email"', false)->assertSee('name="password"', false);
    }

    public function test_a01_login_dengan_akun_cabang_masuk_ke_dasbor_cabangnya(): void
    {
        $this->post('/admin/login', ['email' => 'peguyangan@matsuprinting.id', 'password' => self::SANDI])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($this->admin('Matsu Printing Peguyangan'));

        $this->get('/admin')
            ->assertOk()
            ->assertSee('admin <b>Matsu Printing Peguyangan</b>', false)
            ->assertSee('wilayah harga Kota')
            ->assertSeeInOrder(['Kategori', 'Produk', 'Bahan &amp; harga', 'Cabang'], false)
            ->assertSee('Produk terbaru diperbarui')
            ->assertSee('Perbarui harga bahan');
    }

    public function test_a01_kata_sandi_salah_ditolak_dan_tetap_di_halaman_login(): void
    {
        $this->from('/admin/login')
            ->post('/admin/login', ['email' => 'admin@matsuprinting.id', 'password' => 'salah123'])
            ->assertRedirect('/admin/login')
            ->assertSessionHas('login_error', 'Email atau kata sandi salah.');

        $this->assertGuest();
    }

    public function test_email_dan_kata_sandi_kosong_ditolak(): void
    {
        $this->post('/admin/login', ['email' => '', 'password' => ''])
            ->assertSessionHasErrors(['email' => 'Email wajib diisi', 'password' => 'Kata sandi wajib diisi']);

        $this->post('/admin/login', ['email' => 'bukan-email', 'password' => 'x'])
            ->assertSessionHasErrors(['email' => 'Format email tidak valid']);
    }

    public function test_halaman_admin_tidak_dapat_dibuka_tanpa_login(): void
    {
        foreach (['/admin', '/admin/kategori', '/admin/produk', '/admin/bahan', '/admin/cabang', '/admin/kata-sandi'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
    }

    public function test_logout_mengakhiri_sesi_dan_kembali_ke_halaman_login(): void
    {
        $this->actingAs($this->admin('Central'))
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_login_dibatasi_setelah_terlalu_banyak_percobaan(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/admin/login', ['email' => 'admin@matsuprinting.id', 'password' => 'salah'.$i]);
        }

        $this->post('/admin/login', ['email' => 'admin@matsuprinting.id', 'password' => self::SANDI])
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan');
    }
}
