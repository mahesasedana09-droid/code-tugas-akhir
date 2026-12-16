@php $isEdit = $product->exists; @endphp
@extends('layouts.admin', [
    'menu' => 'produk',
    'title' => $isEdit ? 'Ubah Produk' : 'Tambah Produk',
    'crumb' => 'Data katalog / Produk / '.($isEdit ? 'Ubah' : 'Tambah'),
])

@section('content')
@if ($errors->any())
    <div class="alert alert-err"><x-icon name="alert" :size="16" /> Periksa kembali isian yang ditandai merah.</div>
@endif

<form action="{{ $isEdit ? route('admin.produk.update', $product) : route('admin.produk.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="two-col">
        <div class="panel">
            <span class="panel-title">Informasi produk</span>

            <div class="field" style="margin-top:14px">
                <label class="lbl" for="name">Nama produk <span class="req">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="inp @error('name') err @enderror" maxlength="150" required>
                @error('name')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            </div>

            <div class="row2">
                <div class="field">
                    <label class="lbl" for="category_id">Kategori <span class="req">*</span></label>
                    <select name="category_id" id="category_id" class="inp @error('category_id') err @enderror" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label class="lbl" for="price_unit">Satuan harga <span class="req">*</span></label>
                    <select name="price_unit" id="price_unit" class="inp @error('price_unit') err @enderror" required>
                        @foreach (\App\Models\Product::UNITS as $value => $label)
                            <option value="{{ $value }}" @selected(old('price_unit', $product->price_unit) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('price_unit')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                </div>
            </div>
            <div class="hint">Satuan harga menentukan rumus estimasi: per m² dan per cm² memakai panjang × lebar × jumlah, sedangkan per kotak memakai jumlah kotak.</div>

            <div class="field">
                <label class="lbl" for="size_rounding">Pembulatan ukuran</label>
                <input type="text" inputmode="decimal" name="size_rounding" id="size_rounding" value="{{ old('size_rounding', $product->size_rounding !== null ? angka($product->size_rounding) : '') }}" class="inp @error('size_rounding') err @enderror" placeholder="Kosongkan bila ukuran tidak dibulatkan" style="max-width:320px">
                @error('size_rounding')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                <div class="hint">Panjang dan lebar dibulatkan ke atas ke kelipatan angka ini sebelum dihitung. Isi dalam satuan ukuran produk: meter untuk per m², sentimeter untuk per cm². Contoh spanduk <b>0,5</b>: ukuran 2,3 m × 0,8 m dihitung 2,5 m × 1 m. Contoh neon box (per cm²) <b>50</b>: 120 cm × 70 cm dihitung 150 cm × 100 cm.</div>
            </div>

            <div class="field">
                <label class="lbl" for="min_unit_price">Harga minimum per buah (Rp)</label>
                <input type="text" inputmode="numeric" name="min_unit_price" id="min_unit_price" value="{{ old('min_unit_price', $product->min_unit_price !== null ? angka($product->min_unit_price) : '') }}" class="inp @error('min_unit_price') err @enderror" placeholder="Kosongkan bila tidak ada batas" style="max-width:320px">
                @error('min_unit_price')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                <div class="hint">Bila harga satu buah (luas × harga bahan) di bawah angka ini, ukurannya terlalu kecil untuk dikerjakan dan pelanggan diminta memperbesar ukuran. Contoh cutting stiker <b>5.000</b>: stiker 5 cm × 3 cm seharga Rp975 tidak dapat dibuat.</div>
            </div>

            <div class="field">
                <label class="lbl" for="description">Deskripsi</label>
                <textarea name="description" id="description" class="inp" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="field">
                <label class="lbl" for="specification">Spesifikasi</label>
                <textarea name="specification" id="specification" class="inp" rows="3" placeholder="Satu spesifikasi per baris">{{ old('specification', $product->specification) }}</textarea>
            </div>

            <div style="display:flex;gap:24px;flex-wrap:wrap;margin-top:16px">
                <label class="switch">
                    <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $product->is_visible))>
                    <span class="sw"></span> Tampilkan di katalog
                </label>
                <label class="switch">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
                    <span class="sw"></span> Produk unggulan
                </label>
            </div>
        </div>

        <div class="panel" style="display:flex;flex-direction:column">
            <span class="panel-title">Gambar produk</span>
            <div class="preview" id="img-preview">
                @if ($isEdit)
                    <x-product-media :product="$product" style="height:100%" />
                @else
                    <x-art type="spanduk" style="height:100%;opacity:.5" />
                @endif
            </div>
            <label class="upload">
                <x-icon name="upload" :size="26" />
                <span id="img-preview-info">Klik untuk {{ $isEdit && $product->image ? 'mengganti' : 'memilih' }} gambar</span><br>
                <span style="font-size:11.5px">JPG atau PNG, maksimal 2 MB</span>
                <input type="file" name="image" accept="image/jpeg,image/png" data-preview="img-preview">
            </label>
            @error('image')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror

            <span class="panel-title" style="display:block;margin-top:20px">Contoh hasil (foto tambahan)</span>
            <div class="hint" style="margin-top:4px">Foto hasil pengerjaan yang tampil di bawah foto utama pada halaman detail produk, agar pelanggan punya gambaran.</div>
            @if ($isEdit && $product->images->isNotEmpty())
                <div class="gal-admin">
                    @foreach ($product->images as $photo)
                        <label class="gal-item">
                            <img src="{{ $photo->url() }}" alt="Foto tambahan {{ $loop->iteration }}" loading="lazy">
                            <span><input type="checkbox" name="delete_images[]" value="{{ $photo->id }}"> Hapus</span>
                        </label>
                    @endforeach
                </div>
            @endif
            <label class="upload">
                <x-icon name="upload" :size="22" />
                <span id="gallery-info">Klik untuk menambah foto (bisa pilih beberapa)</span><br>
                <span style="font-size:11.5px">JPG atau PNG, maksimal 2 MB per foto, 10 foto sekali unggah</span>
                <input type="file" name="gallery[]" accept="image/jpeg,image/png" multiple data-count="gallery-info">
            </label>
            @foreach (['gallery', 'gallery.*'] as $key)
                @error($key)<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            @endforeach

            <div class="form-actions" style="margin-top:auto;padding-top:18px">
                <a href="{{ route('admin.produk.index') }}" class="btn bg">Batal</a>
                <button type="submit" class="btn bp"><x-icon name="check" :size="17" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}</button>
            </div>
        </div>
    </div>
</form>
@endsection
