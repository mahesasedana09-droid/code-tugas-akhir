# Panduan Persiapan dan Pelaksanaan UAT – Matsu Printing

Website sudah siap dipakai untuk skenario UAT P-01 s.d. P-05 (pelanggan) dan
A-01 s.d. A-05 (admin cabang) pada Tabel 2.7 proposal.

## 1. Sebelum UAT (wajib)

1. **Data produk dan harga.** Seeder sudah berisi data asli dari daftar harga Central
   (dikonfirmasi pemilik 14 Desember 2026). Untuk mulai dari data bersih:
   ```
   php artisan migrate:fresh --seed
   ```
   Harga wilayah Desa dan Kota sudah lengkap sesuai konfirmasi mitra.
2. **Periksa data cabang** di menu *Cabang & Kontak*: alamat, nomor WhatsApp, dan jam operasional ketiga
   cabang sudah terisi data asli. Tempel tautan lengkap Google Maps Central dan Sibangkaja
   (login akun cabang masing-masing) agar titik peta tepat.
3. **Ganti kata sandi** ketiga akun lewat menu *Ubah Kata Sandi*.
4. **Upload foto produk** (JPG/PNG, maks. 2 MB, otomatis diperkecil) lewat menu *Produk → Ubah*.
5. Jalankan `php artisan test` dan pastikan semua lulus.
6. Coba sendiri satu kali: hitung estimasi di setiap cabang dan tekan tombol WhatsApp.
   Contoh cek cepat: spanduk Flexy Banner 2,3 m × 0,8 m harus dihitung 2,5 m × 1 m = Rp62.500;
   cutting stiker Oracal 5 cm × 3 cm harus ditolak (di bawah Rp5.000 per buah);
   neon box Backlite 120 cm × 70 cm harus Rp2.850.000.

Akun admin (kata sandi awal `matsu12345`):

| Cabang | Wilayah harga | Email |
|---|---|---|
| Central | Desa | `admin@matsuprinting.id` |
| Matsu Printing Sibangkaja | Desa | `sibangkaja@matsuprinting.id` |
| Matsu Printing Peguyangan | Kota | `peguyangan@matsuprinting.id` |

## 2. Supaya bisa dibuka dari HP responden

### Pilihan A – Hosting (sesuai indikator "situs web daring", disarankan)
Syarat paket: PHP 8.3+, MySQL/MariaDB, bisa atur *document root* atau punya Terminal/SSH, SSL gratis.

1. Buat database + user MySQL di panel hosting.
2. Upload isi folder proyek (tanpa `.env` dan tanpa `node_modules`), ekstrak di luar `public_html`,
   misal `~/matsu`, lalu jalankan `composer install --no-dev --optimize-autoloader` di Terminal hosting.
   (Tanpa Terminal: jalankan perintah itu di laptop dulu, lalu upload beserta folder `vendor`.)
3. Arahkan domain/subdomain ke folder `~/matsu/public`.
   Kalau tidak bisa, salin isi `public/` ke `public_html/`, lalu di `public_html/index.php` ubah
   `__DIR__.'/../` menjadi `__DIR__.'/../matsu/` (dua baris: `vendor/autoload.php` dan `bootstrap/app.php`).
4. Buat `.env` baru di server dari `.env.example`, jalankan `php artisan key:generate`, lalu isi:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_DATABASE=nama_db
   DB_USERNAME=user_db
   DB_PASSWORD=sandi_db
   ```
5. Lewat Terminal hosting: `php artisan migrate --seed --force` lalu `php artisan config:cache`.
   (Tanpa Terminal: ekspor database dari HeidiSQL di laptop, lalu impor lewat phpMyAdmin.)
6. Pastikan folder `storage/`, `bootstrap/cache/`, dan `public/uploads/produk` bisa ditulis (izin 755/775).
7. Aktifkan SSL (Let's Encrypt/AutoSSL) supaya alamatnya https.

### Pilihan B – Laptop + HP satu WiFi / hotspot (untuk uji coba cepat)
1. Laptop dan HP responden tersambung ke WiFi/hotspot yang sama.
2. Di terminal: `ipconfig` → catat **IPv4 Address**, misal `192.168.1.10`.
3. Jalankan: `php artisan serve --host=0.0.0.0 --port=8000`
4. Di HP buka `http://192.168.1.10:8000`. Kalau tidak bisa, izinkan PHP di Windows Firewall
   (Private network).
Catatan: laptop harus menyala selama UAT dan dibawa ke tiap cabang.

## 3. Saat UAT

| Kode | Yang dibuka responden |
|---|---|
| P-01 | Beranda → kolom cari / kategori di Katalog |
| P-02 | Klik produk → halaman detail |
| P-03 | Pilih **Cabang** di formulir estimasi → harga satuan & harga bahan ikut berubah |
| P-04 | Pilih bahan, isi ukuran & jumlah → **Hitung Estimasi** (ukuran spanduk dan neon box dibulatkan ke 0,5 m) |
| P-05 | **Pesan melalui WhatsApp** → WA admin cabang yang dipilih terbuka |
| A-01 | `/admin` → login akun cabang → dasbor menampilkan nama cabang |
| A-02 | Menu **Kategori** → tambah, ubah, hapus |
| A-03 | Menu **Produk** → tambah (dengan foto), ubah, hapus |
| A-04 | Menu **Bahan & Harga** → ubah harga → cek estimasi di cabang tersebut |
| A-05 | Menu **Cabang & Kontak** → ubah alamat/jam/WA → cek halaman Cabang |

Setelah selesai, responden mengisi kuesioner Google Form.
Untuk mengembalikan data uji (misal kategori/produk percobaan), hapus lewat halaman admin.
