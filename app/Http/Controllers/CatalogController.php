<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Outlet;
use App\Models\Product;
use App\Services\PriceEstimator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categorySlug = $request->query('kategori');

        $products = Product::query()
            ->visible()
            ->with(['category', 'activeMaterials'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $categories = Category::query()->whereHas('products', fn ($q) => $q->visible())->orderBy('id')->get();

        return view('public.catalog', compact('products', 'categories', 'search', 'categorySlug'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_visible, 404);

        $product->load(['category', 'activeMaterials', 'images']);
        $outlets = Outlet::query()->whereNotNull('price_region_id')->orderBy('price_region_id')->orderBy('id')->get();

        return view('public.product', compact('product', 'outlets'));
    }

    public function estimate(Request $request, Product $product, PriceEstimator $estimator): View|RedirectResponse
    {
        abort_unless($product->is_visible, 404);

        // Terima koma sebagai pemisah desimal, contoh "1,5".
        $request->merge(collect($request->only(['panjang', 'lebar', 'jumlah']))
            ->map(fn ($v) => is_string($v) ? str_replace(',', '.', trim($v)) : $v)
            ->all());

        $outlet = Outlet::query()->whereNotNull('price_region_id')->find($request->input('cabang'));

        $rules = [
            'cabang' => ['required', Rule::exists('outlets', 'id')->whereNotNull('price_region_id')],
            'bahan' => ['required', Rule::exists('materials', 'id')->where('product_id', $product->id)->where('is_active', true)],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
        ];

        if ($product->isAreaBased()) {
            $rules['panjang'] = ['required', 'numeric', 'gt:0', 'max:100000'];
            $rules['lebar'] = ['required', 'numeric', 'gt:0', 'max:100000'];
        }

        $validator = Validator::make($request->all(), $rules, [
            'gt' => 'Harus lebih dari 0',
            'required' => 'Wajib diisi',
            'numeric' => 'Harus berupa angka',
            'jumlah.integer' => 'Jumlah harus angka bulat lebih dari 0',
            'jumlah.min' => 'Jumlah harus angka lebih dari 0',
            'max' => 'Nilai terlalu besar',
            'cabang.required' => 'Pilih cabang terlebih dahulu',
            'cabang.exists' => 'Cabang tidak tersedia',
            'bahan.required' => 'Pilih bahan terlebih dahulu',
            'bahan.exists' => 'Bahan tidak tersedia',
        ]);

        // Bahan harus memiliki harga pada wilayah harga cabang yang dipilih.
        $validator->after(function ($validator) use ($request, $product, $outlet) {
            $material = $outlet ? $product->activeMaterials()->find($request->input('bahan')) : null;
            if ($material && $material->priceFor($outlet) === null) {
                $validator->errors()->add('bahan', 'Bahan ini belum tersedia di '.$outlet->name);
            }
        });

        // Ukuran terlalu kecil: harga per buah di bawah harga minimum produk (ketentuan ukuran minimum).
        $validator->after(function ($validator) use ($request, $product, $outlet, $estimator) {
            $minimum = $product->minUnitPrice();
            if ($minimum === null || ! $outlet || $validator->errors()->isNotEmpty()) {
                return;
            }

            $price = $product->activeMaterials()->find($request->input('bahan'))?->priceFor($outlet);
            $unitPrice = $price === null ? null
                : $estimator->calculate($product, $price, 1, (float) $request->input('panjang'), (float) $request->input('lebar'));

            if ($unitPrice !== null && $unitPrice < $minimum) {
                $validator->errors()->add('panjang', 'Ukuran terlalu kecil untuk dikerjakan. Harga per buah minimal '
                    .rupiah($minimum).', ukuran ini baru '.rupiah($unitPrice).'. Perbesar ukurannya.');
            }
        });

        // Masukan tidak valid: kembali ke formulir dengan pesan kesalahan di bawah kolom.
        if ($validator->fails()) {
            return redirect()->route('product', $product)->withErrors($validator)->withInput();
        }

        $input = $validator->validated();

        $material = $product->activeMaterials()->findOrFail($input['bahan']);
        $result = $estimator->estimate($product, $material, $outlet, $input);
        $message = $estimator->whatsappMessage($product, $material, $outlet, $result);
        $quantityUnit = $estimator->quantityUnit($product);

        return view('public.estimate', compact('product', 'material', 'outlet', 'result', 'message', 'quantityUnit'));
    }
}
