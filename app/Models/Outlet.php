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
}
