<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Membuat akun admin untuk pengembangan/testing lokal.
 * Jalankan: php artisan db:seed --class=AdminSeeder
 * Ganti password ini sebelum aplikasi dipakai sungguhan.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fastklin.test'],
            ['name' => 'Admin FastKlin', 'password' => 'password', 'role' => 'admin'],
        );
    }
}
