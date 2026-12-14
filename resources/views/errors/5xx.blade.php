@include('errors.layout', [
    'code' => isset($exception) ? $exception->getStatusCode() : 500,
    'title' => 'Terjadi kesalahan pada server',
    'message' => 'Maaf, halaman belum dapat ditampilkan. Silakan coba beberapa saat lagi.',
])
