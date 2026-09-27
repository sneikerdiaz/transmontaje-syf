<?php

namespace Tests\Feature;

use App\Livewire\Posts\CreatePost;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class CreatePostSanitizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tiptap_content_is_sanitized_before_persisting(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $user = User::factory()->create();
        Role::create(['name' => 'Administrador', 'guard_name' => 'web']);
        $user->assignRole('Administrador');

        $this->actingAs($user);

        $rawContent = '<p>Hola <strong>mundo</strong></p><script>alert("x")</script><h2>Subtitulo</h2><img src="javascript:alert(1)" onerror="alert(1)"><a href="javascript:alert(2)">malicioso</a><a href="https://example.com" target="_blank">seguro</a>';

        Livewire::test(CreatePost::class)
            ->set('title', 'Post sanitizado')
            ->set('content', $rawContent)
            ->call('save')
            ->assertHasNoErrors();

        $post = Post::query()->firstOrFail();

        $this->assertStringContainsString('<p>Hola <strong>mundo</strong></p>', $post->content);
        $this->assertStringContainsString('<h2>Subtitulo</h2>', $post->content);
        $this->assertStringContainsString('https://example.com', $post->content);
        $this->assertStringNotContainsString('<script', $post->content);
        $this->assertStringNotContainsString('javascript:', $post->content);
        $this->assertStringNotContainsString('onerror=', $post->content);
    }
}
