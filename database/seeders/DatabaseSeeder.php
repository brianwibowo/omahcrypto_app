<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus factory User::factory(10)->create(); jika ada

        // Buat 1 Akun Admin
        User::factory()->create([
            'name' => 'Admin OmahCrypto',
            'email' => 'admin@omahcrypto.com', // Nanti Anda login pakai ini
            'role' => 'admin' // INI DIA KUNCINYA
            // Password default-nya adalah "password"
        ]);

        // Buat 1 Akun User biasa (opsional, untuk tes)
        User::factory()->create([
            'name' => 'User Biasa',
            'email' => 'user@omahcrypto.com',
            'role' => 'user'
        ]);

        // Panggil PackageSeeder (ini sudah benar)
        $this->call(PackageSeeder::class);
    }
}
