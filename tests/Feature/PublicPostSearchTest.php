<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPostSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_search_returns_matching_posts_and_excerpt_starting_from_query(): void
    {
        $author = User::factory()->create();

        Post::query()->create([
            'user_id' => $author->id,
            'title' => 'Post irrelevante',
            'content' => '<p>Texto sin coincidencias destacables.</p>',
        ]);

        Post::query()->create([
            'user_id' => $author->id,
            'title' => 'Guia de arquitectura moderna',
            'content' => '<p>Contenido de apertura.</p><p>Arquitectura sostenible aplicada a proyectos de alto impacto urbano.</p>',
        ]);

        $response = $this->get(route('public.posts.search', ['q' => 'Arquitectura']));

        $response
            ->assertOk()
            ->assertSee('1 resultado(s) para')
            ->assertSee('Guia de arquitectura moderna')
            ->assertSee('Arquitectura sostenible aplicada a proyectos de alto impacto urbano.');
    }

    public function test_public_search_shows_feedback_when_query_is_too_ambiguous_or_too_broad(): void
    {
        $author = User::factory()->create();

        for ($i = 1; $i <= 101; $i++) {
            Post::query()->create([
                'user_id' => $author->id,
                'title' => "Proyecto {$i}",
                'content' => '<p>Proyecto con texto repetido para volumen de resultados.</p>',
            ]);
        }

        $response = $this->get(route('public.posts.search', ['q' => 'Proyecto']));

        $response
            ->assertOk()
            ->assertSee('Tu busqueda es demasiado amplia.')
            ->assertSee('Se encontraron 101 coincidencias');
    }
}
