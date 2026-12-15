@extends('layouts.admin', ['menu' => 'outlet', 'title' => 'Kelola Cabang dan Kontak', 'crumb' => 'Data katalog / Cabang & Kontak'])

@php $o = $editing; @endphp

@section('content')
<div class="two-col">
    <div class="panel" style="align-self:start">
        <div class="ptop">
            <span class="panel-title">Daftar cabang</span>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead><tr><th>Nama Cabang</th><th>Alamat</th><th>Wilayah Harga</th><th>WhatsApp</th></tr></thead>
                <tbody>
                @forelse ($outlets as $outlet)
                    <tr @if ($editing?->id === $outlet->id) style="background:#F7F9FD" @endif>
                        <td><b>{{ $outlet->name }}</b>@if ($editing?->id === $outlet->id)<div class="sub" style="font-size:12px">Cabang Anda</div>@endif</td>
                        <td style="font-size:13px">{{ $outlet->address }}</td>
                        <td style="font-size:13px">{{ $outlet->priceRegion?->name ?? '–' }}</td>
                        <td style="font-size:13px">{{ $outlet->whatsapp }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">Belum ada cabang.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="note">Data cabang lain hanya ditampilkan. Setiap admin cabang mengubah data cabangnya masing-masing.</div>
    </div>

    <div class="panel" style="align-self:start">
        @if (! $o)
            <span class="panel-title">Ubah data cabang</span>
            <div class="note">Akun ini belum terhubung ke cabang sehingga tidak dapat mengubah data cabang.</div>
        @else
        <span class="panel-title">Ubah data {{ $o->name }}</span>
        <form action="{{ route('admin.outlet.update', $o) }}" method="post">
            @csrf
            @method('PUT')
            <div class="field">
                <label class="lbl" for="o-name">Nama cabang <span class="req">*</span></label>
                <input type="text" name="name" id="o-name" value="{{ old('name', $o->name) }}" class="inp @error('name') err @enderror" required>
                @error('name')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label class="lbl" for="o-address">Alamat <span class="req">*</span></label>
                <textarea name="address" id="o-address" rows="2" class="inp @error('address') err @enderror" style="min-height:60px" required>{{ old('address', $o->address) }}</textarea>
                @error('address')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label class="lbl" for="o-wa">Nomor WhatsApp <span class="req">*</span></label>
                <div class="inp-wrap">
                    <x-icon name="phone" :size="16" />
                    <input type="text" inputmode="tel" name="whatsapp" id="o-wa" value="{{ old('whatsapp', $o->whatsapp) }}" class="inp @error('whatsapp') err @enderror" placeholder="628xxxxxxxxxx" required>
                </div>
                @error('whatsapp')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                <div class="hint">Nomor tujuan tombol "Pesan melalui WhatsApp" saat pelanggan memilih cabang ini. Format kode negara (62); nomor 08… otomatis diubah menjadi 628….</div>
            </div>
            <div class="field">
                <label class="lbl" for="o-maps">Tautan Google Maps</label>
                <input type="url" name="maps_url" id="o-maps" value="{{ old('maps_url', $o->maps_url) }}" class="inp @error('maps_url') err @enderror" placeholder="https://maps.app.goo.gl/...">
                @error('maps_url')<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
                <div class="hint">Dipakai untuk tombol "Petunjuk Arah" dan titik pada peta halaman Cabang. Agar titik peta tepat, salin tautan lengkap dari peramban (berisi koordinat, misalnya <code>@-8.54,115.21</code>). Tautan pendek <code>maps.app.goo.gl</code> tetap bisa dipakai, tetapi peta akan mencari lokasi dari alamat.</div>
                @if ($o->mapCoordinates())
                    <div class="hint" style="color:var(--grn)">Titik peta saat ini: {{ implode(', ', $o->mapCoordinates()) }}</div>
                @endif
            </div>
            <div class="field">
                <label class="lbl" for="o-hours">Jam operasional</label>
                <input type="text" name="opening_hours" id="o-hours" value="{{ old('opening_hours', $o->opening_hours) }}" class="inp" placeholder="08.00–20.00 WITA">
            </div>
            <div class="form-actions">
                <a href="{{ route('admin.outlet.index') }}" class="btn bg">Batal</a>
                <button type="submit" class="btn bp">Simpan</button>
            </div>
        </form>
        @endif
    </div>
</div>
@endsection
