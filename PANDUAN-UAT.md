# Panduan Persiapan dan Pelaksanaan UAT – Matsu Printing

Website sudah siap dipakai untuk skenario UAT P-01 s.d. P-05 (pelanggan) dan
A-01 s.d. A-05 (admin cabang) pada Tabel 2.7 proposal.

## 1. Sebelum UAT (wajib)

1. **Isi data final.** Kalau mau mulai dari data bersih:
   ```
   php artisan migrate:fresh --seed
   ```
   Lalu login sebagai admin tiap cabang dan isi produk, bahan, serta harga wilayahnya
   (Central/Sibangkaja = Desa, Peguyangan = Kota). Atau kirim daftar produk & harga ke Claude
   supaya dimasukkan ke seeder.
2. **Isi nomor WhatsApp asli tiap cabang** di menu *Cabang & Kontak* (login pakai akun cabang
   masing-masing). Tombol "Pesan melalui WhatsApp" mengarah ke nomor ini.
3. **Ganti kata sandi** ketiga akun lewat menu *Ubah Kata Sandi*.
4. **Upload foto produk** (JPG/PNG, maks. 2 MB) lewat menu *Produk → Ubah*.
5. Coba sendiri satu kali: hitung estimasi di setiap cabang dan tekan tombol WhatsApp.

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
2. Zip folder `code` (termasuk `vendor`), upload, ekstrak di luar `public_html`, misal `~/matsu`.
3. Arahkan domain/subdomain ke folder `~/matsu/public`.
   Kalau tidak bisa, salin isi `public/` ke `public_html/`, lalu di `public_html/index.php` ubah
   `__DIR__.'/../` menjadi `__DIR__.'/../matsu/` (dua baris: `vendor/autoload.php` dan `bootstrap/app.php`).
4. Ubah `.env` di server:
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
| P-04 | Pilih bahan, isi ukuran & jumlah → **Hitung Estimasi** |
| P-05 | **Pesan melalui WhatsApp** → WA admin cabang yang dipilih terbuka |
| A-01 | `/admin` → login akun cabang → dasbor menampilkan nama cabang |
| A-02 | Menu **Kategori** → tambah, ubah, hapus |
| A-03 | Menu **Produk** → tambah (dengan foto), ubah, hapus |
| A-04 | Menu **Bahan & Harga** → ubah harga → cek estimasi di cabang tersebut |
| A-05 | Menu **Cabang & Kontak** → ubah alamat/jam/WA → cek halaman Cabang |

Setelah selesai, responden mengisi kuesioner Google Form.
Untuk mengembalikan data uji (misal kategori/produk percobaan), hapus lewat halaman admin.
