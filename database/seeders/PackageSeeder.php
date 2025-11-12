<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Package::updateOrCreate(
            ['slug' => 'bulanan'], // Kunci unik untuk mencari
            [
                'name' => 'Paket Bulanan', // Data untuk diisi/update
                'price' => 100000,
                'duration_in_days' => 30
            ]
        );

        Package::updateOrCreate(
            ['slug' => 'tahunan'], // Kunci unik untuk mencari
            [
                'name' => 'Premium Tahunan', // Data untuk diisi/update
                'price' => 1000000,
                'duration_in_days' => 365
            ]
        );
    }
}