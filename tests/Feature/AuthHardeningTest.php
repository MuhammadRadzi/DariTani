<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email, bool $isActive = true): User
    {
        return User::create([
            'name_user' => 'Uji Auth',
            'email_user' => $email,
            'role' => 'customer',
            'is_active' => $isActive,
            'login_with' => 'email',
            'password_hash' => Hash::make('password123'),
        ]);
    }

    public function test_user_nonaktif_tidak_bisa_login(): void
    {
        $user = $this->makeUser('nonaktif@example.test', isActive: false);

        $response = $this->from('/login')->post('/login', [
            'email_user' => $user->email_user,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login')
            ->assertSessionHasErrors([
                'email_user' => 'Email atau password salah.',
            ]);
        $this->assertGuest();
        $this->assertDatabaseMissing('customer', [
            'id_user' => $user->id_user,
        ]);
    }

    public function test_user_aktif_tetap_bisa_login(): void
    {
        $user = $this->makeUser('aktif@example.test');

        $response = $this->post('/login', [
            'email_user' => $user->email_user,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/user');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_dibatasi_per_email_dan_ip(): void
    {
        $target = $this->makeUser('target@example.test');
        $other = $this->makeUser('lain@example.test');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'email_user' => $target->email_user,
                'password' => 'password-salah',
            ])->assertSessionHasErrors('email_user');
        }

        $this->post('/login', [
            'email_user' => $target->email_user,
            'password' => 'password123',
        ])->assertTooManyRequests();
        $this->assertGuest();

        $this->post('/login', [
            'email_user' => $other->email_user,
            'password' => 'password123',
        ])->assertRedirect('/user');
        $this->assertAuthenticatedAs($other);
    }

    public function test_register_dibatasi_per_ip(): void
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->from('/register')->post('/register', [])
                ->assertSessionHasErrors(['name_user', 'email_user', 'password']);
        }

        $this->post('/register', [])->assertTooManyRequests();
    }
}
