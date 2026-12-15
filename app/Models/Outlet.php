<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['price_region_id', 'name', 'address', 'whatsapp', 'maps_url', 'opening_hours'])]
class Outlet extends Model
{
    public function priceRegion(): BelongsTo
    {
        return $this->belongsTo(PriceRegion::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function whatsappUrl(?string $text = null): string
    {
        return 'https://wa.me/'.$this->whatsapp.($text ? '?text='.rawurlencode($text) : '');
    }

    public function directionsUrl(): string
    {
        return $this->maps_url ?: 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->name.' '.$this->address);
    }

    /**
     * Titik koordinat [lat, lng] dari tautan Google Maps bila tersedia.
     * Tautan panjang Google Maps memuat koordinat, misalnya ".../@-8.54,115.21,17z"
     * atau "!3d-8.54!4d115.21" (titik tempat). Tautan pendek (maps.app.goo.gl) tidak.
     *
     * @return array{0: float, 1: float}|null
     */
    public function mapCoordinates(): ?array
    {
        $url = urldecode((string) $this->maps_url);
        $num = '(-?\d{1,3}(?:\.\d+)?)';

        foreach (["/!3d{$num}!4d{$num}/", "/[?&](?:q|query|ll|destination)={$num},\s*{$num}/", "/@{$num},{$num}/"] as $pattern) {
            if (preg_match($pattern, $url, $m) && abs((float) $m[1]) <= 90 && abs((float) $m[2]) <= 180) {
                return [(float) $m[1], (float) $m[2]];
            }
        }

        return null;
    }

    /**
     * Alamat peta tertanam (iframe) Google Maps untuk halaman Cabang.
     * Memakai koordinat dari tautan Google Maps bila ada, selain itu dicari dari alamat cabang.
     */
    public function mapEmbedUrl(): string
    {
        $coordinates = $this->mapCoordinates();
        $query = $coordinates ? $coordinates[0].','.$coordinates[1] : $this->address;

        return 'https://maps.google.com/maps?q='.rawurlencode($query).'&z=16&hl=id&output=embed';
    }
}
