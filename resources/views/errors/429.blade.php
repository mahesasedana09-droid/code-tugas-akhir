@php
    $wait = (int) (isset($exception) ? ($exception->getHeaders()['Retry-After'] ?? 60) : 60);
@endphp
@include('errors.layout', [
    'code' => 429,
    'title' => 'Terlalu banyak percobaan',
    'message' => 'Permintaan terlalu sering dalam waktu singkat. Tunggu sekitar '.max(1, (int) ceil($wait / 60)).' menit, lalu coba lagi.',
    'primary' => ['url' => url()->previous(), 'label' => 'Kembali', 'icon' => 'back'],
])
