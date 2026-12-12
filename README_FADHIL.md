# Integrasi fitur Fadhil: Pemesanan dan Riwayat Pesanan

Basis proyek adalah ZIP terbaru kelompok. AuthController, RoleMiddleware, bootstrap/app.php, halaman login/register, dashboard, serta migration role/no_telepon milik tim dipertahankan. Route pesanan ditambahkan ke routes/web.php tanpa mengganti route yang sudah ada.

## Fitur
- Form pemesanan dengan layanan, nama, nomor HP, alamat, berat, tanggal penjemputan, dan catatan.
- Validasi server-side dan hitung harga server-side.
- Kode transaksi unik, riwayat per akun, pagination, dan detail pesanan.
- Pemeriksaan kepemilikan pesanan agar akun lain tidak bisa membuka detail.

## Kontrak integrasi dengan anggota
- Vito (Kelola Layanan): gunakan tabel `laundry_services` dan kolom `name`, `description`, `price_per_kg`, `estimated_days`, `is_active`.
- Vito/fitur tracking (Kelola Pesanan): gunakan tabel `laundry_orders`; nilai status: `pending`, `processing`, `ready`, `completed`, `cancelled`.
- Login/Register tetap menggunakan AuthController tim. Tidak ada sistem autentikasi kedua.

## Menjalankan
`composer install`, siapkan `.env` dan database, lalu `php artisan key:generate`, `php artisan migrate --seed`, `php artisan serve`.

Tarif seeder hanya contoh: reguler Rp7.000/kg, express Rp12.000/kg, cuci+setrika Rp9.000/kg. Ganti setelah kelompok menetapkan harga final. Jangan jalankan `migrate:fresh` pada database yang berisi data penting.
