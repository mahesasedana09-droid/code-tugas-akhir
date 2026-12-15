@include('errors.layout', [
    'code' => 419,
    'title' => 'Sesi telah berakhir',
    'message' => 'Halaman ini dibuka terlalu lama sehingga sesi berakhir demi keamanan dan data belum tersimpan. Kembali ke halaman sebelumnya, muat ulang, lalu ulangi.',
    'primary' => ['url' => url()->previous(), 'label' => 'Kembali dan Coba Lagi', 'icon' => 'back'],
    'secondary' => request()->is('admin', 'admin/*') ? ['url' => url('/admin/login'), 'label' => 'Halaman Login', 'icon' => 'lock'] : false,
])
