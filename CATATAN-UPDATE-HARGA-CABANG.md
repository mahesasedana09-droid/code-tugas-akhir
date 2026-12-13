# Catatan update website: harga per cabang (26 Nov 2026)

Kode di `Tugas Akhir\code` diupdate supaya sesuai proposal final (pasca sempro).
File lama sebelum diubah dicadangkan di `Tugas Akhir\cadangan\code-sebelum-harga-cabang-26nov`.

## Yang berubah
1. **Basis data** (3 migration baru, data lama tidak hilang)
   - Tabel baru `price_regions` (Desa, Kota) dan `material_prices` (harga bahan per wilayah).
   - Kolom `price` di `materials` dipindah ke `material_prices`; harga lama disalin ke Desa dan Kota.
   - `outlets.price_region_id` (Central & Sibangkaja = Desa, Peguyangan = Kota), `users.outlet_id` (admin per cabang).
2. **Estimasi harga**: formulir sekarang diawali pilihan **Cabang**. Harga bahan berubah otomatis sesuai wilayah cabang,
   bahan yang belum punya harga di wilayah itu tidak bisa dipilih. `PriceEstimator` punya `area()`, `calculate()`,
   `whatsappMessage()`; `Material::priceFor($outlet)`. Rincian & pesan WA mencantumkan cabang, dan tombol WA ke nomor cabang yang dipilih.
3. **Admin per cabang**: 3 akun (kata sandi awal `matsu12345`):
   - Central: `admin@matsuprinting.id`
   - Sibangkaja: `sibangkaja@matsuprinting.id`
   - Peguyangan: `peguyangan@matsuprinting.id`
   Dasbor dan pojok kanan atas menampilkan nama cabang.
4. **Bahan & Harga**: admin hanya mengisi/mengubah harga wilayah cabangnya; harga wilayah lain cuma ditampilkan.
   Hapus = hapus harga wilayahnya saja (bahan ikut terhapus kalau tidak ada harga di wilayah lain).
5. **Cabang & Kontak** (dulu Outlet & Kontak): admin hanya bisa mengubah data cabangnya sendiri (cabang lain ditolak, 403).
   Tambah/hapus cabang dan pengaturan "nomor WhatsApp admin" terpisah dihapus; tombol "Chat Admin" umum memakai nomor Central.
6. **Label**: menu Outlet → Cabang, alamat `/outlet` → `/cabang` (alamat lama dialihkan). Alamat 3 cabang sesuai proposal.
7. **Data contoh**: harga contoh Desa sedikit lebih mahal dari Kota (mis. Flexi 280 gr: Desa Rp28.000, Kota Rp25.000/m²).
   Produk & harga masih contoh, nanti diganti data final.

## Cara menjalankan di laptop
Laragon → Start All → Terminal:
```
cd "C:\Users\gigab\Documents\Tugas Akhir\code"
php artisan migrate
php artisan db:seed
php artisan serve
```
Mau mulai dari data bersih: `php artisan migrate:fresh --seed`.

## Pengujian yang sudah dijalankan (server lokal, SQLite)
22 skenario Black Box otomatis, semua berhasil: login benar/salah, akses admin tanpa login, CRUD kategori,
hapus kategori berisi produk ditolak, ubah harga hanya wilayah sendiri, harga huruf/negatif ditolak,
ubah WA cabang sendiri, ubah cabang lain ditolak (403), filter & pencarian, detail produk,
harga ikut cabang (3×1×2 spanduk: Kota Rp150.000, Desa Rp174.000), stiker 10×5×50 @6 = Rp15.000,
kartu nama 3 × Rp38.000 = Rp114.000, validasi kosong/0/negatif/huruf, desimal koma 2,5 → Rp62.500,
WA ke nomor cabang dipilih, halaman Cabang, bahan tanpa harga di wilayah ditolak.
Juga dicek: upgrade dari database lama (`migrate`) dan `migrate:fresh --seed` sama-sama jalan.
Belum dicek di MySQL Laragon langsung (dites pakai SQLite).
