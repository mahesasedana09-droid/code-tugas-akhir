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
 *
 * Ketentuan tambahan: bila produk memiliki pembulatan ukuran, p dan l dibulatkan
 * ke atas ke kelipatan tersebut sebelum dihitung (contoh 2,3 m × 0,8 m → 2,5 m × 1 m).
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

        return round($this->area($product->roundSize($length), $product->roundSize($width)) * $price * $quantity);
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

        // Ukuran yang dihitung setelah pembulatan ukuran produk (bila ada).
        $calcLength = $product->roundSize($length);
        $calcWidth = $product->roundSize($width);
        $area = $this->area($calcLength, $calcWidth);

        return [
            'area_based' => true,
            'length' => $length,
            'width' => $width,
            'calc_length' => $calcLength,
            'calc_width' => $calcWidth,
            'rounded' => $calcLength !== $length || $calcWidth !== $width,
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
            if ($result['rounded'] ?? false) {
                $lines[] = 'Ukuran: '.angka($result['length']).' '.$u.' × '.angka($result['width']).' '.$u;
                $lines[] = 'Ukuran dihitung: '.angka($result['calc_length']).' '.$u.' × '.angka($result['calc_width']).' '.$u
                    .' ('.angka($result['area']).' '.$product->unitLabel().')';
            } else {
                $lines[] = 'Ukuran: '.angka($result['length']).' '.$u.' × '.angka($result['width']).' '.$u
                    .' ('.angka($result['area']).' '.$product->unitLabel().')';
            }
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
