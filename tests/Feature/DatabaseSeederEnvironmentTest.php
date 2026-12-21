<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DatabaseSeederEnvironmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_akun_dan_data_demo_di_testing(): void
    {
        $this->runDatabaseSeeder();

        $this->assertDatabaseCount('user', 4);
        $this->assertDatabaseHas('user', ['email_user' => 'admin@daritani.co.id']);
        $this->assertDatabaseHas('user', ['email_user' => 'daengbaso@daritani.co.id']);
        $this->assertDatabaseHas('user', ['email_user' => 'rudy@daritani.co.id']);
        $this->assertDatabaseHas('user', ['email_user' => 'radzi@daritani.co.id']);
        $this->assertDatabaseCount('farm', 3);
        $this->assertDatabaseCount('product', 6);
        $this->assertDatabaseCount('cart', 1);
        $this->assertDatabaseCount('bookmark', 2);
    }

    public function test_seeder_production_tidak_membuat_akun_atau_data_demo(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config(['app.admin_seed_password' => 'password-admin-yang-kuat']);

        $this->runDatabaseSeeder();

        $this->assertDatabaseCount('user', 1);
        $this->assertDatabaseHas('user', [
            'email_user' => 'admin@daritani.co.id',
            'role' => 'admin',
        ]);
        $this->assertDatabaseMissing('user', ['email_user' => 'daengbaso@daritani.co.id']);
        $this->assertDatabaseMissing('user', ['email_user' => 'rudy@daritani.co.id']);
        $this->assertDatabaseMissing('user', ['email_user' => 'radzi@daritani.co.id']);

        // Kategori adalah data referensi, sedangkan sisanya data demo.
        $this->assertDatabaseCount('category', 4);
        $this->assertDatabaseCount('farmer', 0);
        $this->assertDatabaseCount('customer', 0);
        $this->assertDatabaseCount('farm', 0);
        $this->assertDatabaseCount('product', 0);
        $this->assertDatabaseCount('cart', 0);
        $this->assertDatabaseCount('bookmark', 0);
    }

    public function test_seeder_production_gagal_tanpa_admin_seed_password(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config(['app.admin_seed_password' => null]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_SEED_PASSWORD wajib diisi');

        $this->runDatabaseSeeder();
    }

    public function test_seeder_production_menolak_password_demo_untuk_admin(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config(['app.admin_seed_password' => 'password']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_SEED_PASSWORD wajib diisi');

        $this->runDatabaseSeeder();
    }

    private function runDatabaseSeeder(): void
    {
        // Jalankan seeder langsung agar test production tidak berhenti di
        // prompt konfirmasi perintah db:seed.
        (new DatabaseSeeder)->setContainer($this->app)->__invoke();
    }
}
