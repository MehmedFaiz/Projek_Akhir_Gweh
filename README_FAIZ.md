# Fitur Faiz: Dashboard, Profil, Informasi Layanan

File baru:
- app/Http/Controllers/DashboardController.php, ProfileController.php, ServiceInfoController.php
- resources/views/dashboard.blade.php (diganti), profile/show.blade.php, services/index.blade.php

File yang diubah sedikit:
- routes/web.php: /dashboard sekarang lewat DashboardController, plus route /profil dan /layanan
- resources/views/layouts/fastklin-orders.blade.php: tambah link Layanan dan Profil di navbar
- resources/views/orders/create.blade.php: layanan terpilih otomatis dari ?layanan=ID (tombol "Pesan layanan ini")

Tidak ada migration baru. Jalankan seperti biasa: php artisan migrate --seed lalu php artisan serve.

Penyeragaman tema (tanpa mengubah field, route, atau logika):
- resources/views/layouts/app.blade.php: dipakai login, register, dan admin dashboard; kini memakai warna, kartu, dan tombol yang sama dengan layouts/fastklin-orders (latar #f5f8fc, biru #1769e0, kartu radius 16px).
- resources/views/admin/dashboard.blade.php: dibungkus kartu agar sama dengan halaman lain.
