<?php

namespace Tests\Unit;

use App\Models\Outlet;
use Tests\TestCase;

/**
 * Pengujian unit titik peta cabang dari tautan Google Maps.
 */
class PetaCabangTest extends TestCase
{
    private function cabang(?string $mapsUrl, string $alamat = 'Jl. Rijasa No. 6, Sibangkaja'): Outlet
    {
        return new Outlet(['maps_url' => $mapsUrl, 'address' => $alamat, 'name' => 'Central']);
    }

    public function test_koordinat_titik_tempat_dari_tautan_lengkap(): void
    {
        $url = 'https://www.google.com/maps/place/Matsu+Printing/@-8.5401,115.2203,17z/data=!3m1!4b1!4m6!3m5!1s0x0:0x0!8m2!3d-8.5405!4d115.2209';

        $this->assertSame([-8.5405, 115.2209], $this->cabang($url)->mapCoordinates());
    }

    public function test_koordinat_dari_tautan_dengan_at_atau_parameter_q(): void
    {
        $this->assertSame([-8.6123, 115.2101], $this->cabang('https://www.google.com/maps/@-8.6123,115.2101,18z')->mapCoordinates());
        $this->assertSame([-8.6, 115.21], $this->cabang('https://maps.google.com/?q=-8.6,115.21')->mapCoordinates());
    }

    public function test_tautan_pendek_atau_kosong_tidak_memiliki_koordinat(): void
    {
        $this->assertNull($this->cabang('https://maps.app.goo.gl/AbCdEf123')->mapCoordinates());
        $this->assertNull($this->cabang(null)->mapCoordinates());
    }

    public function test_peta_memakai_alamat_bila_koordinat_tidak_tersedia(): void
    {
        $url = $this->cabang(null)->mapEmbedUrl();

        $this->assertStringStartsWith('https://maps.google.com/maps?q=', $url);
        $this->assertStringContainsString(rawurlencode('Jl. Rijasa No. 6, Sibangkaja'), $url);
        $this->assertStringContainsString('output=embed', $url);
    }

    public function test_peta_memakai_koordinat_bila_tersedia(): void
    {
        $url = $this->cabang('https://www.google.com/maps/@-8.6123,115.2101,18z')->mapEmbedUrl();

        $this->assertStringContainsString('q='.rawurlencode('-8.6123,115.2101'), $url);
    }
}
