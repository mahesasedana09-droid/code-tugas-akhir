<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'slug', 'price_unit', 'description', 'specification', 'image', 'is_visible', 'is_featured'])]
class Product extends Model
{
    public const UNITS = [
        'm2' => 'Per meter persegi (m²)',
        'cm2' => 'Per sentimeter persegi (cm²)',
        'box' => 'Per kotak',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function activeMaterials(): HasMany
    {
        return $this->materials()->where('is_active', true)->with('prices')->orderBy('name');
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    public function isAreaBased(): bool
    {
        return $this->price_unit !== 'box';
    }

    /** Simbol satuan harga: m², cm², atau kotak. */
    public function unitLabel(): string
    {
        return match ($this->price_unit) {
            'm2' => 'm²',
            'cm2' => 'cm²',
            default => 'kotak',
        };
    }

    /** Satuan ukuran panjang dan lebar pada formulir estimasi. */
    public function lengthUnit(): string
    {
        return $this->price_unit === 'm2' ? 'm' : 'cm';
    }

    /**
     * Harga bahan aktif termurah, ditampilkan sebagai "harga mulai".
     * Tanpa cabang: termurah dari semua wilayah harga.
     */
    public function startingPrice(?Outlet $outlet = null): ?float
    {
        $materials = $this->relationLoaded('activeMaterials') ? $this->activeMaterials : $this->activeMaterials()->get();

        $min = $materials
            ->map(fn (Material $m) => $outlet ? $m->priceFor($outlet) : $m->lowestPrice())
            ->filter(fn ($p) => $p !== null)
            ->min();

        return $min === null ? null : (float) $min;
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('uploads/produk/'.$this->image) : null;
    }
}
