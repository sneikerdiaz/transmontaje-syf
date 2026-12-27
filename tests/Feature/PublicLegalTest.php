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

    public function test_documented_company_details_are_visible_in_legal_notice(): void
    {
        $this->get('/aviso-legal')->assertOk()
            ->assertSee('TRANSMONTAJE.SYF, S.L.')
            ->assertSee('B72576085')
            ->assertSee('Carrer Mossèn Josep Pons, 1, 2.º, oficina 14')
            ->assertSee('08228 Terrassa')
            ->assertSee('tomo 48480, folio 124, hoja 585348')
            ->assertSee('administracion@grupotransmontaje.com')
            ->assertSee('tel:+34643670478', false)
            ->assertDontSee('{tax_id}');
    }

    public function test_privacy_discloses_distinct_job_board_purposes_even_after_registration_is_paused(): void
    {
        config(['job_board.enabled' => false]);
        $this->get('/privacidad')->assertOk()
            ->assertSee('Si está habilitada la bolsa')
            ->assertSee('Bolsa de trabajo y colaboración profesional');

        config([
            'job_board.enabled' => true,
            'job_board.privacy_contact' => 'administracion@grupotransmontaje.com',
            'job_board.retention_days' => 180,
        ]);
        $this->get('/privacidad')->assertOk()
            ->assertSee('Profesionales que buscan empleo')
            ->assertSee('Autónomos y colaboradores')
            ->assertSee('180 días')
            ->assertDontSee('{job_board_email}');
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
