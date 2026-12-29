<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://daritani.co.id']);
    }

    public function test_unknown_page_uses_custom_404_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('404')
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Ke beranda');
    }

    public function test_error_views_render_without_vite_assets(): void
    {
        foreach (['403', '419', '500'] as $status) {
            $html = view("errors.{$status}")->render();

            $this->assertStringContainsString($status, $html);
            $this->assertStringContainsString('DariTani', $html);
            $this->assertStringNotContainsString('/build/assets/', $html);
        }
    }

    public function test_landing_page_has_canonical_social_and_structured_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://daritani.co.id/">', false)
            ->assertSee('<meta property="og:url" content="https://daritani.co.id/">', false)
            ->assertSee('<meta property="og:image" content="https://daritani.co.id/images/Petani1.jpg">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"@type":"WebPage"', false);
    }

    public function test_sitemap_contains_only_public_home_page(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>https://daritani.co.id/</loc>', false)
            ->assertDontSee('/login')
            ->assertDontSee('/admin');

        $this->assertNotFalse(simplexml_load_string($response->getContent()));
    }

    public function test_robots_points_to_sitemap_and_blocks_private_routes(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /user')
            ->assertSee('Sitemap: https://daritani.co.id/sitemap.xml');
    }
}
