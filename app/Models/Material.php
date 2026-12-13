<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['product_id', 'name', 'is_active'])]
class Material extends Model
{
    protected $touches = ['product'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(MaterialPrice::class);
    }

    /** Harga satuan bahan pada wilayah harga tertentu, null bila belum diisi. */
    public function priceInRegion(?int $regionId): ?float
    {
        if ($regionId === null) {
            return null;
        }

        $price = $this->relationLoaded('prices')
            ? $this->prices->firstWhere('price_region_id', $regionId)?->price
            : $this->prices()->where('price_region_id', $regionId)->value('price');

        return $price === null ? null : (float) $price;
    }

    /** Harga satuan bahan sesuai wilayah harga cabang yang dipilih pelanggan. */
    public function priceFor(Outlet $outlet): ?float
    {
        return $this->priceInRegion($outlet->price_region_id);
    }

    /** Harga terendah dari semua wilayah, untuk "harga mulai" pada katalog. */
    public function lowestPrice(): ?float
    {
        $min = $this->relationLoaded('prices') ? $this->prices->min('price') : $this->prices()->min('price');

        return $min === null ? null : (float) $min;
    }
}
