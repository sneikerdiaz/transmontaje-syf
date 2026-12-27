<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicContactAssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_contact_has_real_channels_and_local_assistant(): void
    {
        config(['contact.whatsapp'=>'34643670478','contact.form_enabled'=>false]);
        Mail::shouldReceive('raw')->never();
        $response = $this->get('/contacto')->assertOk()
            ->assertSee('Contacta con nosotros')->assertSee('¿Te ayudamos?')
            ->assertSee('mailto:administracion@grupotransmontaje.com')
            ->assertSee('https://wa.me/34643670478?text=', false)
            ->assertSee('contacto/assistant-v1.js')
            ->assertSee('No guardamos el chat')
            ->assertDontSee('name="privacy_read"', false);
        $this->assertSame(1, substr_count($response->getContent(), 'id="tmj-assistant-panel"'));
        $this->assertSame(2, substr_count($response->getContent(), 'data-contact-whatsapp'));
    }

    public function test_home_and_public_sections_have_chat_but_private_login_does_not(): void
    {
        foreach (['/','/empresa','/obra-publica','/proyectos','/trabaja-con-nosotros'] as $path) {
            $this->get($path)->assertOk()->assertSee('data-tmj-assistant', false);
        }
        $this->get('/login')->assertOk()->assertDontSee('data-tmj-assistant', false);
    }

    public function test_unconfigured_or_invalid_whatsapp_never_generates_link(): void
    {
        foreach (['','+34 643 670 478','javascript:alert(1)'] as $invalid) {
            config(['contact.whatsapp'=>$invalid]);
            $this->get('/contacto')->assertOk()->assertDontSee('data-contact-whatsapp', false);
        }
    }

    public function test_smtp_control_is_not_changed_by_contact_widget(): void
    {
        config(['contact.form_enabled'=>true, 'mail.default'=>'log']);
        Mail::shouldReceive('raw')->never();
        $this->get('/contacto')->assertOk()->assertDontSee('name="privacy_read"', false);
        $this->post('/contacto', [])->assertRedirect('/contacto')->assertSessionHas('contact_failed');
    }
}
