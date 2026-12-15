<?php

namespace Tests\Feature;

use App\Models\Outlet;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Halaman kesalahan tampil dalam bahasa Indonesia.
 */
class HalamanErrorTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_tidak_ditemukan_berbahasa_indonesia(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Lihat Katalog')
            ->assertDontSee('Not Found');
    }

    public function test_sesi_berakhir_419_berbahasa_indonesia(): void
    {
        Route::get('/_uji/419', fn () => abort(419));

        $this->get('/_uji/419')->assertStatus(419)->assertSee('Sesi telah berakhir')->assertDontSee('Page Expired');
    }

    public function test_kesalahan_server_dan_pemeliharaan_berbahasa_indonesia(): void
    {
        $this->assertStringContainsString('Terjadi kesalahan pada server', view('errors.500')->render());
        $this->assertStringContainsString('Situs sedang diperbarui', view('errors.503')->render());
    }

    public function test_halaman_kesalahan_tetap_tampil_tanpa_basis_data(): void
    {
        // Halaman 500 tidak boleh mengakses basis data agar tetap tampil saat basis data bermasalah.
        DB::listen(fn ($q) => $this->fail('Halaman kesalahan menjalankan query: '.$q->sql));

        $this->assertStringContainsString('Matsu Printing', view('errors.500')->render());
    }

    public function test_seeder_data_awal_berjalan(): void
    {
        $this->seed();

        $this->get('/')->assertOk();
        $this->get('/katalog')->assertOk();
        $this->get('/cabang')->assertOk()->assertSee('Matsu Printing Peguyangan');
        $this->assertSame(3, User::whereNotNull('outlet_id')->count());

        // Contoh mitra: Stiker Ritrama 10 cm × 5 cm = 50 × Rp190 = Rp9.500 masih bisa dibuat,
        // sedangkan 5 cm × 5 cm = Rp4.750 di bawah harga minimal Rp5.000.
        $ritrama = Product::where('slug', 'stiker-ritrama')->firstOrFail();
        $isian = ['cabang' => Outlet::value('id'), 'bahan' => $ritrama->materials()->value('id'), 'jumlah' => 1];
        $this->get(route('estimate', [$ritrama, 'panjang' => 10, 'lebar' => 5] + $isian))->assertOk()->assertSee('Rp9.500');
        $this->get(route('estimate', [$ritrama, 'panjang' => 5, 'lebar' => 5] + $isian))->assertSessionHasErrors('panjang');
    }
}
