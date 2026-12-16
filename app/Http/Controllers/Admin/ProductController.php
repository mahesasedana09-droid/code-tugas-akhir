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
            // Foto baru milik Matsu Printing sendiri, kredit foto contoh tidak berlaku lagi.
            $data['image_credit'] = null;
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
        // Terima koma sebagai pemisah desimal, contoh "0,5".
        $rounding = str_replace(',', '.', trim((string) $request->input('size_rounding')));
        // Harga minimum boleh ditulis dengan titik ribuan, contoh "5.000".
        $minimum = str_replace(['.', ','], ['', '.'], trim((string) $request->input('min_unit_price')));
        $request->merge([
            'size_rounding' => $rounding === '' ? null : $rounding,
            'min_unit_price' => $minimum === '' ? null : $minimum,
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('products', 'name')->ignore($product)],
            'category_id' => ['required', 'exists:categories,id'],
            'price_unit' => ['required', Rule::in(array_keys(Product::UNITS))],
            'size_rounding' => ['nullable', 'numeric', 'gt:0', 'max:1000'],
            'min_unit_price' => ['nullable', 'numeric', 'gt:0', 'max:9999999999'],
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
            'size_rounding' => 'pembulatan ukuran',
            'min_unit_price' => 'harga minimum per buah',
            'image' => 'gambar produk',
        ]);

        unset($data['image']);
        // Kartu nama (per kotak) tidak memiliki ukuran sehingga tidak memakai pembulatan.
        $data['size_rounding'] = $data['price_unit'] === 'box' ? null : ($data['size_rounding'] ?? null);
        $data['min_unit_price'] = $data['price_unit'] === 'box' ? null : ($data['min_unit_price'] ?? null);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

    /** Sisi terpanjang gambar produk setelah diperkecil (piksel). */
    private const IMAGE_MAX_SIDE = 1200;

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $directory = public_path('uploads/produk');
        $name = Str::random(20);

        // Foto diperkecil dan disimpan sebagai JPG agar halaman katalog tetap ringan di ponsel.
        if ($jpeg = $this->compressImage($file->getRealPath())) {
            File::ensureDirectoryExists($directory);
            File::put($directory.'/'.$name.'.jpg', $jpeg);

            return $name.'.jpg';
        }

        // Ekstensi GD tidak tersedia atau gambar tidak terbaca: simpan berkas asli.
        $name .= '.'.$file->extension();
        $file->move($directory, $name);

        return $name;
    }

    /** Memperkecil gambar hingga sisi terpanjang IMAGE_MAX_SIDE dan mengubahnya menjadi JPG. */
    private function compressImage(string $path): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $source = @imagecreatefromstring((string) file_get_contents($path));
        if (! $source) {
            return null;
        }

        // Foto dari ponsel sering tersimpan miring; putar sesuai data orientasinya.
        if (function_exists('exif_read_data')) {
            $angle = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($path)['Orientation'] ?? 0] ?? 0;
            if ($angle !== 0 && ($rotated = imagerotate($source, $angle, 0))) {
                $source = $rotated;
            }
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, self::IMAGE_MAX_SIDE / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        // Latar putih untuk PNG transparan.
        $target = imagecreatetruecolor($newWidth, $newHeight);
        imagefill($target, 0, 0, imagecolorallocate($target, 255, 255, 255));
        imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        imagejpeg($target, null, 82);

        return ob_get_clean() ?: null;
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
