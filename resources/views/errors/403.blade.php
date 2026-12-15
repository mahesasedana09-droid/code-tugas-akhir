@php
    $reason = isset($exception) ? trim($exception->getMessage()) : '';
    $generic = ['', 'Forbidden', 'This action is unauthorized.'];
@endphp
@include('errors.layout', [
    'code' => 403,
    'title' => 'Akses ditolak',
    'message' => in_array($reason, $generic, true) ? 'Anda tidak memiliki izin untuk membuka atau mengubah halaman ini.' : $reason,
    'secondary' => ['url' => url()->previous(), 'label' => 'Kembali', 'icon' => 'back'],
])
