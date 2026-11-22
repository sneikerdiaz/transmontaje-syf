<?php

namespace Tests\Feature\Admin;

use App\Models\GalleryImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MediaManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['media.disk' => 'public']);

        Role::firstOrCreate(['name' => 'Administrador']);
    }

    public function test_media_page_includes_the_upload_modal_and_delete_controls(): void
    {
        $this->actingAs($this->admin())
            ->get(route('media.index', 'galeria'))
            ->assertOk()
            ->assertSee('upload-modal', false)
            ->assertSee('media-files', false)
            ->assertSee('upload-preview', false);
    }

    public function test_admin_uploads_multiple_gallery_images_in_one_request(): void
    {
        $response = $this->actingAs($this->admin())
            ->post(route('media.store', 'galeria'), [
                'images' => [
                    [
                        'file' => UploadedFile::fake()->image('galeria-1.jpg', 120, 90),
                        'original_name' => 'galeria-1.jpg',
                        'sort_order' => 0,
                    ],
                    [
                        'file' => UploadedFile::fake()->image('galeria-2.jpg', 120, 90),
                        'original_name' => 'galeria-2.jpg',
                        'sort_order' => 1,
                    ],
                ],
            ]);

        $response->assertRedirect();

        $this->assertDatabaseCount('gallery_images', 2);
        $this->assertDatabaseHas('gallery_images', ['original_name' => 'galeria-1.jpg']);

        $image = GalleryImage::query()->where('original_name', 'galeria-2.jpg')->firstOrFail();
        Storage::disk('public')->assertExists($image->path);
    }

    public function test_admin_reorders_and_deletes_gallery_images(): void
    {
        Storage::disk('public')->put('galeria/a.jpg', 'a');
        Storage::disk('public')->put('galeria/b.jpg', 'b');

        $first = GalleryImage::create(['path' => 'galeria/a.jpg', 'original_name' => 'a.jpg', 'sort_order' => 0]);
        $second = GalleryImage::create(['path' => 'galeria/b.jpg', 'original_name' => 'b.jpg', 'sort_order' => 1]);

        $this->actingAs($this->admin())
            ->postJson(route('media.reorder', 'galeria'), ['ordered_ids' => [$second->id, $first->id]])
            ->assertOk();

        $this->assertSame(0, $second->refresh()->sort_order);
        $this->assertSame(1, $first->refresh()->sort_order);

        $this->actingAs($this->admin())
            ->deleteJson(route('media.destroy', ['galeria', $second->id]))
            ->assertOk();

        $this->assertDatabaseMissing('gallery_images', ['id' => $second->id]);
        Storage::disk('public')->assertMissing('galeria/b.jpg');
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Administrador');

        return $user;
    }
}
