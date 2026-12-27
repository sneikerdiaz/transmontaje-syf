<?php

namespace Tests\Feature;

use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class JobBoardTest extends TestCase
{
    use RefreshDatabase;

    private function enable(): void
    {
        config([
            'job_board.enabled' => true,
            'job_board.legal_review_approved' => true,
            'job_board.privacy_contact' => 'privacy@example.com',
            'job_board.retention_days' => 180,
        ]);
        Cache::put(JobApplication::PURGE_HEARTBEAT, true, now()->addHours(2));
    }

    private function payload(): array
    {
        return [
            'name' => 'Profesional de prueba',
            'email' => 'candidate@example.com',
            'phone' => '+34 600 000 000',
            'profile_type' => 'autonomo',
            'speciality' => 'Electricidad',
            'area' => 'Terrassa',
            'availability' => 'ahora',
            'consent_autonomo' => '1',
        ];
    }

    public function test_default_disabled_blocks_collection_even_with_direct_post(): void
    {
        config(['job_board.enabled' => false]);
        $this->withoutVite()->get('/trabaja-con-nosotros')->assertOk()->assertDontSee('Registrar mi perfil');
        $this->post(route('tsyf.trabajo.store'), $this->payload())->assertStatus(503);
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_enabled_ui_registers_minimum_fields_and_consent_without_sending_mail(): void
    {
        $this->enable();
        Mail::fake();
        $this->freezeTime();
        $this->withoutVite()->get('/trabaja-con-nosotros')->assertOk()
            ->assertSee('Registrar mi perfil')->assertSee('privacy@example.com');
        $this->post(route('tsyf.trabajo.store'), $this->payload())
            ->assertRedirect(route('tsyf.trabajo').'#bolsa-trabajo');
        $application = JobApplication::query()->sole();
        $this->assertSame('Electricidad', $application->speciality);
        $this->assertSame(now()->timestamp, $application->consented_at->timestamp);
        $this->assertSame(now()->addDays(180)->timestamp, $application->expires_at->timestamp);
        $this->assertSame(JobApplication::NOTICE_VERSIONS['autonomo'], $application->notice_version);
        Mail::assertNothingSent();
        Mail::assertNothingQueued();
    }

    public function test_invalid_config_and_consent_are_rejected(): void
    {
        $this->enable();
        config(['job_board.privacy_contact' => 'invalid']);
        $this->post(route('tsyf.trabajo.store'), $this->payload())->assertStatus(503);
        $this->enable();
        $payload = $this->payload();
        unset($payload['consent_autonomo']);
        $this->post(route('tsyf.trabajo.store'), $payload)->assertSessionHasErrors('consent_autonomo');
        $payload['consent_autonomo'] = '1';
        $payload['website'] = 'spam';
        $this->post(route('tsyf.trabajo.store'), $payload)->assertSessionHasErrors('website');
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_private_review_requires_role_and_specific_permission_and_deletion_confirmation(): void
    {
        $this->enable();
        $this->post(route('tsyf.trabajo.store'), $this->payload());
        $application = JobApplication::query()->sole();
        $this->get(route('admin.job-board.index'))->assertRedirect(route('login'));
        $admin = User::factory()->create();
        $admin->assignRole(Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'web']));
        $this->actingAs($admin)->get(route('admin.job-board.index'))->assertForbidden();
        $admin->givePermissionTo(Permission::firstOrCreate(['name' => 'gestionar bolsa de trabajo', 'guard_name' => 'web']));
        $this->actingAs($admin)->get(route('admin.job-board.index'))->assertForbidden();
        $hr = User::factory()->create();
        $role = Role::firstOrCreate(['name' => 'RRHH', 'guard_name' => 'web']);
        $role->givePermissionTo(Permission::findByName('gestionar bolsa de trabajo', 'web'));
        $hr->assignRole($role);
        $this->actingAs($hr)->get(route('admin.job-board.index'))->assertForbidden();
        $hr->givePermissionTo(Permission::findByName('gestionar bolsa de trabajo', 'web'));
        $this->withoutVite()->actingAs($hr)->get(route('admin.job-board.index'))
            ->assertOk()->assertSee('candidate@example.com')->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        $response = $this->get(route('admin.job-board.index'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
        $this->delete(route('admin.job-board.destroy', $application))->assertSessionHasErrors('confirm_delete');
        $this->assertModelExists($application);
        $this->delete(route('admin.job-board.destroy', $application), ['confirm_delete' => '1'])
            ->assertRedirect(route('admin.job-board.index'));
        $this->assertModelMissing($application);
    }

    public function test_legal_review_scheduler_and_retention_gates(): void
    {
        $this->enable();
        config(['job_board.legal_review_approved' => false]);
        $this->post(route('tsyf.trabajo.store'), $this->payload())->assertStatus(503);
        $this->enable();
        Cache::forget(JobApplication::PURGE_HEARTBEAT);
        $this->post(route('tsyf.trabajo.store'), $this->payload())->assertStatus(503);
        $this->enable();
        config(['job_board.retention_days' => 181]);
        $this->post(route('tsyf.trabajo.store'), $this->payload())->assertStatus(503);
    }

    public function test_each_profile_requires_its_own_consent(): void
    {
        $this->enable();
        $payload = $this->payload();
        $payload['profile_type'] = 'profesional';
        $this->post(route('tsyf.trabajo.store'), $payload)
            ->assertSessionHasErrors(['consent_autonomo', 'consent_profesional']);
        unset($payload['consent_autonomo']);
        $payload['consent_profesional'] = '1';
        $this->post(route('tsyf.trabajo.store'), $payload)->assertRedirect();
        $this->assertSame(JobApplication::NOTICE_VERSIONS['profesional'], JobApplication::query()->sole()->notice_version);
    }

    public function test_registration_throttles_and_retention_command_purges_expired_only(): void
    {
        $this->enable();
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('tsyf.trabajo.store'), $this->payload())->assertRedirect();
        }
        $this->post(route('tsyf.trabajo.store'), $this->payload())->assertStatus(429);
        $first = JobApplication::query()->firstOrFail();
        $first->update(['expires_at' => now()->subMinute()]);
        $this->artisan('job-board:purge-expired')->assertSuccessful();
        $this->assertTrue(Cache::has(JobApplication::PURGE_HEARTBEAT));
        $this->assertModelMissing($first);
        $this->assertDatabaseCount('job_applications', 2);
    }
}
