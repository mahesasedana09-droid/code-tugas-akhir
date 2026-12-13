<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Outlet;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Kelola bahan dan harga. Admin hanya dapat mengisi dan mengubah harga
 * pada wilayah harga cabangnya sendiri (KF-13).
 */
class MaterialController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! $outlet = $this->outlet($request)) {
            return $this->noBranch();
        }

        $products = Product::with('category')->orderBy('category_id')->orderBy('name')->get();
        $product = $products->firstWhere('id', (int) $request->query('produk')) ?? $products->first();
        $materials = $product?->materials()->with('prices.priceRegion')->orderBy('name')->get() ?? collect();
        $regionId = $outlet->price_region_id;

        return view('admin.materials', compact('products', 'product', 'materials', 'outlet', 'regionId'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $outlet = $this->outlet($request)) {
            return $this->noBranch();
        }

        $data = $this->validated($request);
        $product = Product::findOrFail($request->input('product_id'));

        // Bila bahan dengan nama yang sama sudah dibuat cabang lain, cukup tambahkan harga wilayah ini.
        $material = $product->materials()->firstOrCreate(['name' => $data['name']], ['is_active' => $data['is_active']]);
        $material->prices()->updateOrCreate(['price_region_id' => $outlet->price_region_id], ['price' => $data['price']]);

        return redirect()->route('admin.bahan.index', ['produk' => $product->id])
            ->with('success', 'Bahan dan harga wilayah '.$outlet->priceRegion->name.' berhasil disimpan');
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        if (! $outlet = $this->outlet($request)) {
            return $this->noBranch();
        }

        $data = $this->validated($request, $material);
        $material->update(['name' => $data['name'], 'is_active' => $data['is_active']]);
        $material->prices()->updateOrCreate(['price_region_id' => $outlet->price_region_id], ['price' => $data['price']]);

        return redirect()->route('admin.bahan.index', ['produk' => $material->product_id])
            ->with('success', 'Harga bahan berhasil diperbarui');
    }

    /** Menghapus harga wilayah cabang admin; bahan ikut terhapus bila tidak ada harga di wilayah lain. */
    public function destroy(Request $request, Material $material): RedirectResponse
    {
        if (! $outlet = $this->outlet($request)) {
            return $this->noBranch();
        }

        $productId = $material->product_id;
        $material->prices()->where('price_region_id', $outlet->price_region_id)->delete();

        if (! $material->prices()->exists()) {
            $material->delete();
            $message = 'Bahan berhasil dihapus';
        } else {
            $message = 'Harga bahan untuk wilayah '.$outlet->priceRegion->name.' dihapus. Bahan tetap tersedia di wilayah lain.';
        }

        return redirect()->route('admin.bahan.index', ['produk' => $productId])->with('success', $message);
    }

    private function outlet(Request $request): ?Outlet
    {
        $outlet = $request->user()->outlet;

        return $outlet && $outlet->price_region_id ? $outlet->loadMissing('priceRegion') : null;
    }

    private function noBranch(): RedirectResponse
    {
        return redirect()->route('admin.dashboard')
            ->with('error', 'Akun ini belum terhubung ke cabang sehingga tidak dapat mengubah harga.');
    }

    private function validated(Request $request, ?Material $material = null): array
    {
        $request->merge([
            'form_id' => $material?->id ?? 'new',
            'price' => str_replace(['.', ','], ['', '.'], (string) $request->input('price')),
        ]);

        $data = $request->validate([
            'product_id' => [$material ? 'nullable' : 'required', 'exists:products,id'],
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
        ], [
            'price.gt' => 'Harga satuan harus lebih dari 0.',
        ], ['name' => 'nama bahan', 'price' => 'harga satuan']);

        unset($data['product_id']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
