<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLegalTest extends TestCase
{
    use RefreshDatabase;

    public function test_legal_pages_are_available_and_linked(): void
    {
        $pages = [
            '/aviso-legal' => 'Aviso legal',
            '/privacidad' => 'Política de privacidad',
            '/politica-de-cookies' => 'Política de cookies',
        ];

        foreach ($pages as $path => $title) {
            $this->get($path)
                ->assertOk()
                ->assertSee($title)
                ->assertSee('Última actualización');
        }

        $this->get('/')
            ->assertOk()
            ->assertSee(route('legal.notice'), false)
            ->assertSee(route('legal.privacy'), false)
            ->assertSee(route('legal.cookies'), false);
    }

    public function test_staging_noindex_and_robots(): void
    {
        config(['seo.noindex' => true]);

        $this->get('/')->assertSee('noindex,nofollow', false);
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /')
            ->assertDontSee('Sitemap:');
    }

    public function test_sitemap_is_available(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertDontSee('/empresa');
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
