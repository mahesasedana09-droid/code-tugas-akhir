<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categoryId = $request->query('kategori');

        $products = Product::query()
            ->with('category')
            ->withCount('materials')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->orderBy('category_id')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_visible' => true]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = $this->storeImage($request);

        $product = Product::create($data);

        return redirect()->route('admin.bahan.index', ['produk' => $product->id])
            ->with('success', 'Produk berhasil ditambahkan. Silakan tambahkan pilihan bahan dan harganya.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);
        $data['slug'] = $this->uniqueSlug($data['name'], $product->id);

        if ($image = $this->storeImage($request)) {
            $this->deleteImage($product);
            $data['image'] = $image;
        }

        $product->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteImage($product);
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('products', 'name')->ignore($product)],
            'category_id' => ['required', 'exists:categories,id'],
            'price_unit' => ['required', Rule::in(array_keys(Product::UNITS))],
            'description' => ['nullable', 'string', 'max:2000'],
            'specification' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'image.mimes' => 'Gambar harus berformat JPG atau PNG.',
        ], [
            'name' => 'nama produk',
            'category_id' => 'kategori',
            'price_unit' => 'satuan harga',
            'image' => 'gambar produk',
        ]);

        unset($data['image']);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $name = Str::random(20).'.'.$file->extension();
        $file->move(public_path('uploads/produk'), $name);

        return $name;
    }

    private function deleteImage(Product $product): void
    {
        if ($product->image) {
            File::delete(public_path('uploads/produk/'.$product->image));
        }
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
