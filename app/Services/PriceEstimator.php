<?php

namespace App\Services;

use App\Models\Material;
use App\Models\Outlet;
use App\Models\Product;

/**
 * Menghitung estimasi harga sesuai subbab 2.3.2 proposal.
 *
 * Produk berbasis luas (spanduk, stiker, reklame):
 *   L = p × l                (2.1)
 *   E = L × Hb × q           (2.2)
 * Kartu nama (per kotak):
 *   E = k × Hk               (2.3)
 *
 * Hb dan Hk adalah harga satuan bahan pada wilayah harga cabang yang dipilih.
 */
class PriceEstimator
{
    /** Luas cetakan, Persamaan (2.1). */
    public function area(float $length, float $width): float
    {
        return $length * $width;
    }

    /** Estimasi harga (Rp), Persamaan (2.2) atau (2.3) sesuai satuan produk. */
    public function calculate(Product $product, float $price, int $quantity, float $length = 0, float $width = 0): float
    {
        if (! $product->isAreaBased()) {
            return round($quantity * $price);
        }

        return round($this->area($length, $width) * $price * $quantity);
    }

    /**
     * @param  array{panjang?: float, lebar?: float, jumlah: int}  $input
     * @return array<string, mixed>
     */
    public function estimate(Product $product, Material $material, Outlet $outlet, array $input): array
    {
        $price = (float) $material->priceFor($outlet);
        $qty = (int) $input['jumlah'];

        if (! $product->isAreaBased()) {
            return [
                'area_based' => false,
                'price' => $price,
                'quantity' => $qty,
                'total' => $this->calculate($product, $price, $qty),
                'formula' => angka($qty).' × '.angka($price),
            ];
        }

        $length = (float) $input['panjang'];
        $width = (float) $input['lebar'];
        $area = $this->area($length, $width);

        return [
            'area_based' => true,
            'length' => $length,
            'width' => $width,
            'area' => $area,
            'price' => $price,
            'quantity' => $qty,
            'total' => $this->calculate($product, $price, $qty, $length, $width),
            'formula' => angka($area).' × '.angka($price).' × '.angka($qty),
        ];
    }

    /** Pesan WhatsApp otomatis berisi rincian estimasi untuk admin cabang. */
    public function whatsappMessage(Product $product, Material $material, Outlet $outlet, array $result): string
    {
        $lines = ['Halo Admin '.$outlet->name.', saya ingin memesan:', ''];
        $lines[] = 'Cabang: '.$outlet->name;
        $lines[] = 'Produk: '.$product->name;
        $lines[] = 'Bahan: '.$material->name;

        if ($result['area_based']) {
            $u = $product->lengthUnit();
            $lines[] = 'Ukuran: '.angka($result['length']).' '.$u.' × '.angka($result['width']).' '.$u
                .' ('.angka($result['area']).' '.$product->unitLabel().')';
            $lines[] = 'Jumlah: '.angka($result['quantity']).' '.$this->quantityUnit($product);
        } else {
            $lines[] = 'Jumlah: '.angka($result['quantity']).' kotak';
        }

        $lines[] = 'Estimasi harga: '.rupiah($result['total']);
        $lines[] = '';
        $lines[] = 'Mohon konfirmasi harga akhir dan ketersediaannya. Terima kasih.';

        return implode("\n", $lines);
    }

    public function quantityUnit(Product $product): string
    {
        return match ($product->price_unit) {
            'm2' => 'lembar',
            'box' => 'kotak',
            default => 'buah',
        };
    }
}
