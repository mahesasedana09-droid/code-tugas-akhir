# Katalog Elektronik Matsu Printing

Situs web katalog produk dengan fitur estimasi harga untuk Matsu Printing
(spanduk, stiker, reklame, dan kartu nama). Dibangun dengan **Laravel 13**,
**PHP 8.3+**, dan **MySQL 8.4** sesuai proposal Karya Terapan.

## Fitur

**Pelanggan (tanpa akun)**
- Beranda: banner, kategori produk beserta satuan harga, produk unggulan
- Katalog: pencarian nama produk, filter kategori, pesan "produk tidak ditemukan"
- Detail produk + formulir estimasi (kolom menyesuaikan satuan harga)
- Rincian estimasi: ukuran, luas, harga bahan, jumlah, langkah hitung, total
- Validasi masukan (kosong, nol, negatif, bukan angka) di bawah kolom yang salah
- Tombol **Pesan melalui WhatsApp** dengan pesan otomatis berisi rincian estimasi
- Halaman outlet: alamat, jam operasional, tombol WhatsApp dan petunjuk arah

**Admin** (`/admin`)
- Login/logout, dasbor ringkasan
- Kelola kategori (modal), produk (gambar JPG/PNG maks. 2 MB, status tampil),
  bahan & harga per produk, outlet & nomor WhatsApp admin, ubah kata sandi

### Rumus estimasi (subbab 2.3.2)
| Satuan produk | Rumus |
|---|---|
| per m² (spanduk) / per cm² (stiker, reklame) | `L = p × l`, `E = L × Hb × q` |
| per kotak (kartu nama) | `E = k × Hk` |

Contoh: spanduk 3 m × 1 m, Flexi Rp25.000/m² (wilayah Kota), 2 lembar → 3 × 25.000 × 2 = **Rp150.000**.
Logika ada di `app/Services/PriceEstimator.php`.

## Menjalankan di komputer (Laragon)

Folder `vendor/` sudah disertakan, jadi tidak perlu `composer install`.

1. Pastikan Laragon memakai **PHP 8.3 atau lebih baru**
   (klik kanan Laragon → PHP → Version). Jalankan **Start All**.
2. Buat database bernama `matsu_printing`
   (Laragon → Database → HeidiSQL → klik kanan → Create new → Database),
   atau di terminal: `mysql -u root -e "CREATE DATABASE matsu_printing"`.
3. Buka **Terminal** Laragon, masuk ke folder proyek:
   ```
   cd "C:\Users\gigab\Documents\Tugas Akhir\code"
   ```
4. Buat tabel dan isi data awal:
   ```
   php artisan migrate --seed
   ```
5. Jalankan server:
   ```
   php artisan serve
   ```
6. Buka <http://localhost:8000> untuk katalog dan <http://localhost:8000/admin> untuk admin.

Akun admin awal (satu akun per cabang, kata sandi awal `matsu12345`,
segera ganti lewat menu **Ubah Kata Sandi**):

| Cabang | Wilayah harga | Email |
|---|---|---|
| Central | Desa | `admin@matsuprinting.id` |
| Matsu Printing Sibangkaja | Desa | `sibangkaja@matsuprinting.id` |
| Matsu Printing Peguyangan | Kota | `peguyangan@matsuprinting.id` |

Admin hanya bisa mengubah harga bahan untuk wilayah harga cabangnya dan data
cabangnya sendiri. Pelanggan memilih cabang di formulir estimasi; harga dan
nomor WhatsApp tujuan mengikuti cabang yang dipilih.

Kalau database lama sudah ada, cukup jalankan `php artisan migrate` lalu
`php artisan db:seed` (harga lama disalin ke wilayah Desa dan Kota).

Pengaturan database ada di file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
Kalau password MySQL root di Laragon tidak kosong, isi `DB_PASSWORD`.

Untuk mengulang data dari awal: `php artisan migrate:fresh --seed`.

## Data contoh

Nama bahan, harga, alamat outlet ketiga, dan nomor WhatsApp masih **data contoh**
dari rancangan antarmuka. Ganti melalui halaman admin, atau ubah
`database/seeders/CatalogSeeder.php` dan `OutletSeeder.php` lalu jalankan ulang seeder.

## Struktur penting

```
app/Http/Controllers/          Halaman pelanggan (Home, Catalog, Outlet)
app/Http/Controllers/Admin/    Halaman admin
app/Models/                    Category, Product, Material, MaterialPrice, PriceRegion, Outlet, User
app/Services/PriceEstimator.php  Perhitungan estimasi + pesan WhatsApp
database/migrations/           Struktur tabel MySQL
database/seeders/              Data awal
resources/views/public/        Tampilan pelanggan (Blade)
resources/views/admin/         Tampilan admin (Blade)
public/css/app.css             Gaya tampilan (biru tua, jingga, hijau WhatsApp)
public/js/app.js               Validasi formulir, modal, pratinjau gambar
public/uploads/produk/         Gambar produk yang diunggah admin
routes/web.php                 Daftar URL
```

## Unggah ke hosting

1. Unggah seluruh isi folder, arahkan *document root* domain ke folder `public/`.
2. Salin `.env`, ubah `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domainanda`,
   dan data database hosting.
3. Jalankan `php artisan migrate --seed --force`, lalu
   `php artisan config:cache` dan `php artisan route:cache`.
