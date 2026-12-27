<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSeoTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_URL = 'https://grupotransmontaje.com';

    private function enableApprovedProduction(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config(['seo.noindex' => false, 'seo.legal_review_approved' => true]);
    }

    public function test_indexing_is_opt_in_even_on_production_domain(): void
    {
        $this->enableApprovedProduction();
        config(['seo.legal_review_approved' => false]);

        $this->get(self::PUBLIC_URL.'/')
            ->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('noindex,nofollow', false);

        $this->get(self::PUBLIC_URL.'/robots.txt')
            ->assertSee('Disallow: /')
            ->assertDontSee('Sitemap:');
    }

    public function test_staging_never_indexes_even_with_production_flags(): void
    {
        $this->enableApprovedProduction();
        $stage = 'https://cliente-transmontaje.94.130.96.48.sslip.io';

        $this->get($stage.'/')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertDontSee('rel="canonical"', false);

        $this->get($stage.'/robots.txt')->assertSee('Disallow: /')
            ->assertDontSee('Sitemap:');

        $this->get($stage.'/sitemap.xml')->assertOk()->assertDontSee('<loc>', false);
    }

    public function test_approved_home_has_metadata_canonical_and_schema(): void
    {
        $this->enableApprovedProduction();

        $this->get(self::PUBLIC_URL.'/?utm_source=test')->assertOk()
            ->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('<meta name="robots" content="index,follow">', false)
            ->assertSee('<link rel="canonical" href="'.self::PUBLIC_URL.'/">', false)
            ->assertSee('application/ld+json')
            ->assertSee('B72576085')
            ->assertSee('TRANSMONTAJE.SYF, S.L.')
            ->assertDontSee('utm_source');
    }

    public function test_public_page_is_discoverable_but_admin_is_not(): void
    {
        $this->enableApprovedProduction();

        $this->get(self::PUBLIC_URL.'/empresa')->assertOk()
            ->assertSee('Empresa | Transmontaje SYF')
            ->assertSee('<link rel="canonical" href="'.self::PUBLIC_URL.'/empresa">', false);

        $this->get(self::PUBLIC_URL.'/login')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->get(self::PUBLIC_URL.'/robots.txt')
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /dashboard')
            ->assertSee('Sitemap: '.self::PUBLIC_URL.'/sitemap.xml');

        $this->get(self::PUBLIC_URL.'/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.self::PUBLIC_URL.'/empresa</loc>', false)
            ->assertDontSee('/dashboard')->assertDontSee('/admin')
            ->assertDontSee('/login')->assertDontSee('/storage/private');
    }

    public function test_meaningful_pagination_preserved_and_tracking_removed(): void
    {
        $this->enableApprovedProduction();

        $this->get(self::PUBLIC_URL.'/proyectos?page=2&utm_campaign=example')->assertOk()
            ->assertSee('<link rel="canonical" href="'.self::PUBLIC_URL.'/proyectos?page=2">', false);
    }
}
