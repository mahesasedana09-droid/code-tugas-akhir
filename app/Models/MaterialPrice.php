<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Harga satuan bahan pada satu wilayah harga. */
#[Fillable(['material_id', 'price_region_id', 'price'])]
class MaterialPrice extends Model
{
    protected $touches = ['material'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function priceRegion(): BelongsTo
    {
        return $this->belongsTo(PriceRegion::class);
    }
}
