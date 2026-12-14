<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\DataUji;
use Tests\TestCase;

/**
 * Pengujian Black Box ubah kata sandi admin (Tabel 2.2 no. 14, Gambar 2.21).
 */
class KataSandiTest extends TestCase
{
    use DataUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buatDataUji();
        $this->actingAs($this->admin('Central'));
    }

    public function test_halaman_ubah_kata_sandi_menampilkan_indikator_kekuatan(): void
    {
        $this->get('/admin/kata-sandi')->assertOk()->assertSee('data-strength', false);
    }

    public function test_kata_sandi_berhasil_diubah_dan_dapat_dipakai_login(): void
    {
        $this->put('/admin/kata-sandi', [
            'current_password' => self::SANDI,
            'password' => 'SandiBaru2026',
            'password_confirmation' => 'SandiBaru2026',
        ])->assertSessionHas('success', 'Kata sandi berhasil diubah');

        $this->assertTrue(Hash::check('SandiBaru2026', $this->admin('Central')->password));

        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => 'admin@matsuprinting.id', 'password' => 'SandiBaru2026'])->assertRedirect('/admin');
    }

    public function test_kata_sandi_lama_salah_ditolak(): void
    {
        $this->put('/admin/kata-sandi', [
            'current_password' => 'bukanSandi1',
            'password' => 'SandiBaru2026',
            'password_confirmation' => 'SandiBaru2026',
        ])->assertSessionHasErrors(['current_password' => 'Kata sandi lama tidak sesuai.']);
    }

    public function test_konfirmasi_kata_sandi_tidak_sama_ditolak(): void
    {
        $this->put('/admin/kata-sandi', [
            'current_password' => self::SANDI,
            'password' => 'SandiBaru2026',
            'password_confirmation' => 'SandiBaru2025',
        ])->assertSessionHasErrors(['password_confirmation' => 'Konfirmasi kata sandi tidak sama.']);

        $this->assertTrue(Hash::check(self::SANDI, $this->admin('Central')->password));
    }

    public function test_kata_sandi_baru_minimal_8_karakter_huruf_dan_angka(): void
    {
        foreach (['abc12', 'hanyahuruf', '1234567890'] as $sandi) {
            $this->put('/admin/kata-sandi', [
                'current_password' => self::SANDI,
                'password' => $sandi,
                'password_confirmation' => $sandi,
            ])->assertSessionHasErrors('password');
        }
    }
}
