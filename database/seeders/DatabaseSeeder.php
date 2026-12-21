<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Di semua environment hanya admin dan kategori referensi yang
        // dibuat. UserSeeder membatasi akun petani/pembeli demo ke
        // local/testing dan mewajibkan ADMIN_SEED_PASSWORD di luar itu.
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
        ]);

        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        // Kebun, produk, keranjang, dan bookmark berikut adalah data demo
        // yang bergantung pada akun demo, jadi tidak boleh ikut ter-seed
        // ke staging/production.
        $this->call([
            FarmerFarmSeeder::class,
            ProductSeeder::class,
            CartSeeder::class,
            BookmarkSeeder::class,
        ]);
    }
}
