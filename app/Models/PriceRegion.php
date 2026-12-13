<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Wilayah harga, yaitu Desa (Central dan Sibangkaja) dan Kota (Peguyangan). */
#[Fillable(['name'])]
class PriceRegion extends Model
{
    public function outlets(): HasMany
    {
        return $this->hasMany(Outlet::class);
    }

    public function materialPrices(): HasMany
    {
        return $this->hasMany(MaterialPrice::class);
    }
}
