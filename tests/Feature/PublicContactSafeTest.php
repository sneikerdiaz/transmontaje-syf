<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicContactSafeTest extends TestCase
{
    use RefreshDatabase;

    private function inquiry(): array
    {
        return ['name' => 'Prueba ficticia', 'email' => 'test@example.invalid', 'area' => 'Otro', 'message' => 'Consulta sintética', 'privacy_read' => '1'];
    }

    public function test_default_off_direct_contact_and_no_mail(): void
    {
        config(['contact.form_enabled' => false]);
        Mail::shouldReceive('raw')->never();
        $this->get('/contacto')->assertOk()->assertSee('administracion@grupotransmontaje.com')->assertSee('08228 Terrassa')->assertDontSee('name="privacy_read"', false);
        $this->post('/contacto', $this->inquiry())->assertRedirect('/contacto')->assertSessionHas('contact_failed');
    }

    public function test_log_transport_cannot_accept_form(): void
    {
        config(['contact.form_enabled' => true, 'mail.default' => 'log']);
        Mail::shouldReceive('raw')->never();
        $this->post('/contacto', $this->inquiry())->assertRedirect('/contacto')->assertSessionHas('contact_failed');
    }

    public function test_smtp_failure_does_not_claim_success(): void
    {
        config(['contact.form_enabled' => true, 'mail.default' => 'smtp']);
        Mail::shouldReceive('raw')->once()->andThrow(new \RuntimeException('synthetic SMTP failure'));
        $this->get('/contacto')->assertOk()->assertSee('name="privacy_read"', false);
        $this->post('/contacto', $this->inquiry())->assertRedirect('/contacto')->assertSessionHas('contact_failed')->assertSessionMissing('status');
    }

    public function test_uses_only_company_address_and_no_unnecessary_privacy_field(): void
    {
        config(['contact.form_enabled' => true, 'mail.default' => 'smtp']);
        $message = \Mockery::mock(Message::class);
        $message->shouldReceive('to')->once()->with('administracion@grupotransmontaje.com')->andReturnSelf();
        $message->shouldReceive('subject')->once()->with('Consulta web — TRANSMONTAJE SYF: contacto')->andReturnSelf();
        Mail::shouldReceive('raw')->once()->withArgs(function ($body, $callback) use ($message) {
            $this->assertStringContainsString('Consulta sintética', $body);
            $this->assertStringNotContainsString('privacy_read', $body);
            $callback($message);

            return true;
        })->andReturn(new \stdClass);
        $this->post('/contacto', $this->inquiry())->assertRedirect('/contacto')->assertSessionHas('status')->assertSessionMissing('contact_failed');
    }

    public function test_requires_privacy_acknowledgement(): void
    {
        config(['contact.form_enabled' => true, 'mail.default' => 'smtp']);
        Mail::shouldReceive('raw')->never();
        $data = $this->inquiry();
        unset($data['privacy_read']);
        $this->post('/contacto', $data)->assertSessionHasErrors('privacy_read');
    }
}
