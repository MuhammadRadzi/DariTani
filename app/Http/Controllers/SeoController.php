<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $homeUrl = $this->appUrl();

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{$homeUrl}/</loc>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{$homeUrl}/privasi</loc>
        <changefreq>monthly</changefreq>
        <priority>0.5</priority>
    </url>
    <url>
        <loc>{$homeUrl}/syarat-ketentuan</loc>
        <changefreq>monthly</changefreq>
        <priority>0.5</priority>
    </url>
</urlset>
XML;

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $sitemapUrl = $this->appUrl().'/sitemap.xml';

        $content = <<<TXT
User-agent: *
Allow: /
Disallow: /admin
Disallow: /user
Disallow: /kebun/
Disallow: /keranjang
Disallow: /pesanan
Disallow: /markah
Disallow: /kebun-saya
Disallow: /pesanan-masuk
Disallow: /profil-petani
Disallow: /login
Disallow: /register

Sitemap: {$sitemapUrl}
TXT;

        return response($content."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private function appUrl(): string
    {
        return rtrim((string) config('app.url', 'http://localhost'), '/');
    }
}
