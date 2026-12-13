<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description'])]
class Category extends Model
{
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Kunci ilustrasi bawaan bila produk belum memiliki foto.
     */
    public function artKey(): string
    {
        return match (true) {
            str_contains($this->slug, 'stiker') => 'stiker',
            str_contains($this->slug, 'reklame') => 'reklame',
            str_contains($this->slug, 'kartu') => 'kartu',
            default => 'spanduk',
        };
    }
}
