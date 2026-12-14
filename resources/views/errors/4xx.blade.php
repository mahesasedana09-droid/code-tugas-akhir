@include('errors.layout', [
    'code' => isset($exception) ? $exception->getStatusCode() : 400,
    'title' => 'Permintaan tidak dapat diproses',
    'message' => 'Terjadi kesalahan pada permintaan Anda. Kembali ke halaman sebelumnya atau buka beranda.',
])
