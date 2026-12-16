<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'slug', 'price_unit', 'size_rounding', 'min_unit_price', 'description', 'specification', 'image', 'image_credit', 'is_visible', 'is_featured'])]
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

    /** Kelipatan pembulatan ukuran, null bila produk tidak memakai pembulatan. */
    public function sizeRounding(): ?float
    {
        $step = (float) $this->size_rounding;

        return $this->isAreaBased() && $step > 0 ? $step : null;
    }

    /**
     * Ukuran yang dipakai dalam perhitungan: dibulatkan ke atas ke kelipatan
     * pembulatan produk, misalnya 2,3 m menjadi 2,5 m pada kelipatan 0,5 m.
     */
    public function roundSize(float $value): float
    {
        $step = $this->sizeRounding();

        if ($step === null) {
            return $value;
        }

        // round() mencegah galat pecahan biner, misalnya 1,5 / 0,5 = 3,0000000001.
        return round(ceil(round($value / $step, 6)) * $step, 2);
    }

    /** Harga minimum per buah, null bila produk tidak memiliki batas ukuran terkecil. */
    public function minUnitPrice(): ?float
    {
        $min = (float) $this->min_unit_price;

        return $this->isAreaBased() && $min > 0 ? $min : null;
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

    /** Foto tambahan (galeri) sesuai urutan. */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): ?string
    {
        return $this->image ? self::photoUrl($this->image) : null;
    }

    /** URL foto produk; waktu ubah berkas ikut disertakan agar foto yang diganti tidak tertahan cache browser. */
    public static function photoUrl(string $name): string
    {
        $path = public_path('uploads/produk/'.$name);

        return asset('uploads/produk/'.$name).(is_file($path) ? '?v='.filemtime($path) : '');
    }
}
