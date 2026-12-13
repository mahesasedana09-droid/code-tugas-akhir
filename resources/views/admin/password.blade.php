@extends('layouts.admin', ['menu' => 'sandi', 'title' => 'Ubah Kata Sandi', 'crumb' => 'Akun / Ubah kata sandi'])

@section('content')
<div class="panel" style="max-width:560px">
    <span class="panel-title">Ganti kata sandi akun admin</span>
    <div class="sub" style="margin-top:4px">Gunakan minimal 8 karakter yang terdiri atas huruf dan angka.</div>

    <form action="{{ route('admin.password.update') }}" method="post">
        @csrf @method('PUT')
        @foreach ([
            ['current_password', 'Kata sandi lama', 'current-password', false],
            ['password', 'Kata sandi baru', 'new-password', true],
            ['password_confirmation', 'Konfirmasi kata sandi baru', 'new-password', false],
        ] as [$name, $label, $auto, $meter])
            <div class="field" style="margin-top:16px">
                <label class="lbl" for="{{ $name }}">{{ $label }}</label>
                <div class="inp-wrap">
                    <x-icon name="lock" :size="17" />
                    <input type="password" name="{{ $name }}" id="{{ $name }}" class="inp @error($name) err @enderror" autocomplete="{{ $auto }}" required @if ($meter) data-strength @endif>
                    <button type="button" class="eye" data-eye aria-label="Tampilkan kata sandi"><x-icon name="eye" :size="17" /></button>
                </div>
                @if ($meter)
                    <div class="strength"><span></span><span></span><span></span><span></span></div>
                    <div class="strength-label"></div>
                @endif
                @error($name)<div class="emsg"><x-icon name="alert" :size="13" /> {{ $message }}</div>@enderror
            </div>
        @endforeach
        <div class="form-actions">
            <a href="{{ route('admin.dashboard') }}" class="btn bg">Batal</a>
            <button type="submit" class="btn bp">Simpan Kata Sandi</button>
        </div>
    </form>
</div>
@endsection
