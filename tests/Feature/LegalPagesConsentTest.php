<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesConsentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_privacy_page_is_public_and_explains_whatsapp_and_rights(): void
    {
        $this->get('/privasi')
            ->assertOk()
            ->assertSee('Kebijakan Privasi')
            ->assertSee('nomor WhatsApp dapat ditampilkan')
            ->assertSee('nama pembeli, nomor HP, dan alamat pengiriman')
            ->assertSee('penghapusan atau pemusnahan data pribadi')
            ->assertSee((string) config('legal.contact_email'));
    }

    public function test_terms_page_is_public_and_explains_platform_role(): void
    {
        $this->get('/syarat-ketentuan')
            ->assertOk()
            ->assertSee('Syarat &amp; Ketentuan', false)
            ->assertSee('katalog dan platform penghubung hasil tani')
            ->assertSee('Pesanan dianggap terkonfirmasi setelah petani menyetujui')
            ->assertSee('Penutupan akun dan data');
    }

    public function test_register_page_links_to_legal_documents_and_requires_consent_checkbox(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('name="legal_accepted"', false)
            ->assertSee(route('privacy'), false)
            ->assertSee(route('terms'), false)
            ->assertSee('Saya menyetujui');
    }

    public function test_register_without_legal_consent_is_rejected(): void
    {
        $this->from('/register')->post('/register', [
            'name_user' => 'Pembeli Uji',
            'email_user' => 'pembeli-uji@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors('legal_accepted');

        $this->assertGuest();
        $this->assertDatabaseMissing('user', [
            'email_user' => 'pembeli-uji@example.com',
        ]);
    }

    public function test_register_with_legal_consent_stores_versions_and_timestamp(): void
    {
        $this->post('/register', [
            'name_user' => 'Pembeli Uji',
            'email_user' => 'pembeli-uji@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'legal_accepted' => '1',
        ])->assertRedirect(route('user.index'));

        $user = User::where('email_user', 'pembeli-uji@example.com')->firstOrFail();

        $this->assertSame((string) config('legal.terms_version'), $user->terms_version);
        $this->assertSame((string) config('legal.privacy_version'), $user->privacy_version);
        $this->assertNotNull($user->legal_accepted_at);
        $this->assertAuthenticatedAs($user);
    }

    public function test_sitemap_includes_legal_pages(): void
    {
        config(['app.url' => 'https://daritani.co.id']);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>https://daritani.co.id/privasi</loc>', false)
            ->assertSee('<loc>https://daritani.co.id/syarat-ketentuan</loc>', false);
    }
}
