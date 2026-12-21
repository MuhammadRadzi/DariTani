<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $isDemoEnvironment = app()->environment(['local', 'testing']);

        // Akun demo hanya boleh memakai password yang tercantum di README
        // pada local/testing. Di environment lain, admin wajib memakai
        // ADMIN_SEED_PASSWORD yang kuat dan berbeda dari password demo.
        $adminPassword = $isDemoEnvironment
            ? 'password'
            : config('app.admin_seed_password');

        if (! $isDemoEnvironment && (! is_string($adminPassword) || trim($adminPassword) === '' || $adminPassword === 'password')) {
            throw new RuntimeException(
                'ADMIN_SEED_PASSWORD wajib diisi dengan password kuat sebelum menjalankan seeder di luar local/testing.'
            );
        }

        // --- Admin ---
        $adminUser = User::create([
            'name_user' => 'Admin DariTani',
            'email_user' => 'admin@daritani.co.id',
            'role' => 'admin',
            'is_active' => true,
            'login_with' => 'email',
            'password_hash' => Hash::make($adminPassword),
        ]);

        Admin::create([
            'id_user' => $adminUser->id_user,
            'permission_level' => 'superadmin',
        ]);

        if (! $isDemoEnvironment) {
            return;
        }

        // --- Farmer: Daeng Baso' ---
        $userDaengBaso = User::create([
            'name_user' => "Daeng Baso'",
            'email_user' => 'daengbaso@daritani.co.id',
            'role' => 'farmer',
            'is_active' => true,
            'login_with' => 'email',
            'password_hash' => Hash::make('password'),
        ]);

        // --- Farmer: Rudy ---
        $userRudy = User::create([
            'name_user' => 'Rudy',
            'email_user' => 'rudy@daritani.co.id',
            'role' => 'farmer',
            'is_active' => true,
            'login_with' => 'email',
            'password_hash' => Hash::make('password'),
        ]);

        // --- Customer dummy ---
        $userCustomer = User::create([
            'name_user' => 'Muhammad Radzi',
            'email_user' => 'radzi@daritani.co.id',
            'role' => 'customer',
            'is_active' => true,
            'login_with' => 'email',
            'password_hash' => Hash::make('password'),
        ]);

        Customer::create([
            'id_user' => $userCustomer->id_user,
            'address' => 'Jl. Perintis Kemerdekaan, Makassar',
            'phone' => '081234567890',
            'profile_photo' => null,
        ]);
    }
}
