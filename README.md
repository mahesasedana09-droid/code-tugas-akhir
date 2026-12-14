# Katalog Elektronik Matsu Printing

Situs web katalog produk dengan fitur estimasi harga untuk Matsu Printing
(spanduk, stiker, reklame, dan kartu nama). Dibangun dengan **Laravel 13**,
**PHP 8.3+**, dan **MySQL 8.4** sesuai proposal Karya Terapan.

## Fitur

**Pelanggan (tanpa akun)**
- Beranda: banner, kategori produk beserta satuan harga, produk unggulan, profil singkat Matsu Printing
- Katalog: pencarian nama produk, filter kategori, pesan "produk tidak ditemukan"
- Detail produk + formulir estimasi (kolom menyesuaikan satuan harga)
- Rincian estimasi: ukuran, luas, harga bahan, jumlah, langkah hitung, total
- Validasi masukan (kosong, nol, negatif, bukan angka) di bawah kolom yang salah
- Tombol **Pesan melalui WhatsApp** dengan pesan otomatis berisi rincian estimasi
- Halaman cabang: peta lokasi Google Maps (bisa berpindah antarcabang), alamat, jam operasional,
  tombol WhatsApp dan petunjuk arah
- Halaman kesalahan berbahasa Indonesia (404, 403, 419, 429, 500, 503)

**Admin** (`/admin`)
- Login/logout, dasbor ringkasan
- Kelola kategori (modal), produk (gambar JPG/PNG maks. 2 MB yang otomatis diperkecil, status tampil,
  pembulatan ukuran, harga minimum),
  bahan & harga per produk, outlet & nomor WhatsApp admin, ubah kata sandi

### Rumus estimasi (subbab 2.3.2)
| Satuan produk | Rumus |
|---|---|
| per m² (spanduk) / per cm² (stiker, reklame) | `L = p × l`, `E = L × Hb × q` |
| per kotak (kartu nama) | `E = k × Hk` |

**Pembulatan ukuran** (ketentuan tambahan subbab 2.3.2): tiap produk bisa diberi kelipatan pembulatan
di formulir produk admin. Panjang dan lebar dibulatkan ke atas ke kelipatan itu sebelum dihitung.
Spanduk dan neon box memakai 0,5 m (neon box per cm² diisi 50), misalnya 2,3 m × 0,8 m dihitung 2,5 m × 1 m.

**Harga minimum per buah** (ketentuan ukuran minimum): juga diatur di formulir produk admin. Bila harga
satu buah di bawah angka itu, ukurannya terlalu kecil untuk dikerjakan dan estimasi ditolak dengan pesan.
Cutting stiker memakai Rp5.000, misalnya 5 cm × 3 cm × Rp65 = Rp975 tidak dapat dibuat.

Contoh: spanduk 3 m × 1 m, Flexy Banner Rp25.000/m², 2 lembar → 3 × 25.000 × 2 = **Rp150.000**.
Logika ada di `app/Services/PriceEstimator.php`.

## Menjalankan di komputer

Butuh **PHP 8.3 atau lebih baru** (dengan ekstensi `gd`), **Composer**, dan **MySQL**.
Bisa memakai Laragon (Windows), Herd/DBngin (Mac), atau XAMPP.

1. Pasang dependensi dan siapkan file pengaturan:
   ```
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. Buat database bernama `matsu_printing`, misalnya
   `mysql -u root -e "CREATE DATABASE matsu_printing"`.
3. Buat tabel dan isi data awal:
   ```
   php artisan migrate --seed
   ```
4. Jalankan server:
   ```
   php artisan serve
   ```
5. Buka <http://localhost:8000> untuk katalog dan <http://localhost:8000/admin> untuk admin.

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

Pengaturan database ada di file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
Kalau password MySQL root tidak kosong, isi `DB_PASSWORD`.

Untuk mengulang data dari awal: `php artisan migrate:fresh --seed`.

## Pengujian otomatis (Black Box)

Folder `tests/` berisi pengujian Black Box otomatis untuk seluruh fitur pada Tabel 2.2
dan skenario UAT P-01 s.d. P-05 serta A-01 s.d. A-05, ditambah **40 kasus ketepatan estimasi**
(Indikator 2, Tabel 2.6: 4 produk × 2 wilayah harga × 5 kasus, selisih harus Rp0).

```
composer install          # sekali saja, memasang PHPUnit
php artisan test          # jalankan semua tes
php artisan test --testdox  # daftar skenario dalam kalimat, cocok untuk lampiran laporan
php artisan test --filter KetepatanEstimasiTest   # hanya 40 kasus ketepatan estimasi
```

| File | Isi |
|---|---|
| `tests/Feature/Pelanggan/KatalogTest.php` | Beranda, katalog, pencarian, detail produk (P-01, P-02) |
| `tests/Feature/Pelanggan/EstimasiHargaTest.php` | Pilihan cabang, rincian estimasi, validasi masukan, pesan WhatsApp (P-03 s.d. P-05) |
| `tests/Feature/Pelanggan/CabangTest.php` | Halaman cabang dan peta lokasi |
| `tests/Feature/Admin/*` | Login, kategori, produk, bahan & harga, cabang & kontak, kata sandi (A-01 s.d. A-05) |
| `tests/Feature/KetepatanEstimasiTest.php` | 40 kasus: hasil sistem dibandingkan dengan perhitungan manual |
| `tests/Unit/*` | Rumus estimasi (Persamaan 2.1–2.3) dan titik peta cabang |

Tes memakai data uji sendiri (`tests/Concerns/DataUji.php`) dan basis data SQLite di memori,
sehingga data di MySQL tidak tersentuh. `KetepatanEstimasiTest.php` memakai data asli dari seeder;
saat harga berubah, ubah seeder dan kolom hasil hitung manual di tes itu.
Tes juga berjalan otomatis di GitHub Actions setiap kali kode di-*push* ke `main`.

## Peta cabang

Peta di halaman Cabang dibuat otomatis dari **alamat** cabang. Agar titiknya tepat, admin cabang
bisa menempelkan tautan lengkap Google Maps di menu *Cabang & Kontak* (tautan yang berisi
koordinat, misalnya `.../@-8.54,115.21,17z`); koordinat dari tautan itu yang dipakai untuk peta.

## Data awal

`database/seeders/CatalogSeeder.php` dan `OutletSeeder.php` berisi **data asli** dari mitra
(daftar harga Central dan konfirmasi 14 Desember 2026):

- Dengan kalkulator estimasi: Spanduk Banner Outdoor, Cutting Stiker, Stiker Ritrama, Neon Box Kotak, Kartu Nama.
- Tanpa kalkulator (harga di spesifikasi, tombol Tanya Admin): Stiker Cetak A3, Neon Box Bulat, Huruf Timbul, Plang Nama.
- Harga wilayah Kota berbeda hanya pada Flexy Banner (Rp28.000), Flexy Korea (Rp51.000),
  cutting stiker Oracal (Rp80) dan Gold (Rp90); lainnya sama dengan Desa.
- Alamat, nomor WhatsApp, dan jam operasional ketiga cabang, serta logo.

Yang **masih perlu diisi** lewat halaman admin: tautan Google Maps Central dan Sibangkaja,
foto produk, dan kata sandi akun admin.

## Struktur penting

```
app/Http/Controllers/          Halaman pelanggan (Home, Catalog, Outlet)
app/Http/Controllers/Admin/    Halaman admin
app/Models/                    Category, Product, Material, MaterialPrice, PriceRegion, Outlet, User (7 tabel sesuai ERD)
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

Langkah lengkap ada di `PANDUAN-UAT.md`. Ringkasnya:

1. Unggah isi folder, jalankan `composer install --no-dev --optimize-autoloader`,
   dan arahkan *document root* domain ke folder `public/`.
2. Buat `.env` **baru** di server dari `.env.example`: `APP_ENV=production`, `APP_DEBUG=false`,
   `APP_URL=https://domainanda`, data database hosting, lalu `php artisan key:generate`.
   Jangan memakai `APP_KEY` dari komputer atau dari riwayat repo.
3. Jalankan `php artisan migrate --seed --force`, lalu
   `php artisan config:cache` dan `php artisan route:cache`.
4. Segera ganti kata sandi ketiga akun admin.
