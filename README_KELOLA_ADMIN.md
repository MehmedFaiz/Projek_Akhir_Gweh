# Fitur Admin: Kelola Pesanan dan Kelola Layanan

Semua halaman ada di bawah `/admin` dan hanya bisa dibuka akun dengan `role = admin` (middleware `role:admin` milik tim). Pelanggan yang membuka halaman ini mendapat 403.

## Fitur
**Kelola Pesanan** (`/admin/pesanan`)
- Daftar semua pesanan pelanggan, terbaru di atas, 10 per halaman.
- Filter per status (dengan jumlah pesanan per status) dan pencarian berdasarkan kode pesanan, nama, atau nomor HP.
- Ubah status langsung dari tabel, atau buka Detail untuk mengubah status sekaligus **berat aktual** setelah penimbangan.
- Saat berat diubah, total dihitung ulang di server memakai `price_per_kg` yang tersimpan di pesanan (harga saat pesanan dibuat), bukan harga layanan terbaru.
- Status yang dipakai sesuai kontrak di README_FADHIL.md: `pending`, `processing`, `ready`, `completed`, `cancelled`. Pelanggan langsung melihat status baru di Riwayat/Detail Pesanan.

**Kelola Layanan** (`/admin/layanan`)
- Tambah dan ubah layanan: nama (unik), deskripsi, harga/kg, estimasi hari, aktif/nonaktif.
- Aktifkan/nonaktifkan layanan. Layanan nonaktif tidak muncul di form pemesanan pelanggan (dan di halaman Informasi Layanan, karena halaman itu juga memfilter `is_active`).
- Hapus hanya untuk layanan yang belum pernah dipakai pesanan. Layanan yang sudah dipakai cukup dinonaktifkan, supaya riwayat pesanan tetap utuh.
- Mengubah harga hanya berlaku untuk pesanan baru.

## File
Baru:
- `app/Http/Controllers/Admin/OrderController.php`, `app/Http/Controllers/Admin/ServiceController.php`
- `resources/views/layouts/fastklin-admin.blade.php` (navbar admin, tema sama dengan `layouts/fastklin-orders`)
- `resources/views/admin/orders/index.blade.php`, `show.blade.php`
- `resources/views/admin/services/index.blade.php`, `create.blade.php`, `edit.blade.php`, `_form.blade.php`
- `database/seeders/AdminSeeder.php` (akun admin untuk testing lokal)
- `tests/Feature/AdminKelolaTest.php` (14 test)

Diubah sedikit:
- `routes/web.php`: dua baris `use` dan satu grup route admin baru di bagian bawah. Route yang sudah ada tidak diubah.
- `app/Models/LaundryOrder.php`: daftar status dipindah ke konstanta `LaundryOrder::STATUSES` supaya halaman pelanggan dan admin memakai label yang sama. Label tidak berubah.
- `resources/views/admin/dashboard.blade.php`: sekarang memakai layout admin dan berisi tautan ke Kelola Pesanan dan Kelola Layanan.

Tidak ada migration baru.

## Menjalankan
```
php artisan migrate --seed
php artisan db:seed --class=AdminSeeder
php artisan serve
```
Login admin: `admin@fastklin.test` / `password` (ganti sebelum dipakai sungguhan). Admin otomatis diarahkan ke `/admin/dashboard` setelah login.

Test: `php artisan test --filter=AdminKelolaTest`
