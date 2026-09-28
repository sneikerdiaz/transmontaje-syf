<?php

namespace App\Livewire;

use App\Models\PageImage;
use App\Models\SiteContent;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class ContentManagementForm extends Component
{
    use WithFileUploads;

    public string $mission = '';
    public string $vision = '';
    public string $contact_email = '';
    public string $contact_phone = '';
    public string $facebook_url = '';
    public string $twitter_url = '';
    public string $instagram_url = '';
    public string $youtube_url = '';

    public $logo;
    public $hero_image;
    public $mission_image;
    public $vision_image;

    public string $logoPreviewUrl = '';
    public string $heroPreviewUrl = '';
    public string $missionPreviewUrl = '';
    public string $visionPreviewUrl = '';

    public function mount(): void
    {
        $content = SiteContent::query()->firstOrCreate(
            ['id' => 1],
            SiteContent::defaults(),
        );

        $this->mission = (string) $content->mission;
        $this->vision = (string) $content->vision;
        $this->contact_email = (string) ($content->contact_email ?? '');
        $this->contact_phone = (string) ($content->contact_phone ?? '');
        $this->facebook_url = (string) ($content->facebook_url ?? '');
        $this->twitter_url = (string) ($content->twitter_url ?? '');
        $this->instagram_url = (string) ($content->instagram_url ?? '');
        $this->youtube_url = (string) ($content->youtube_url ?? '');

        $this->refreshPreviewUrls();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'mission' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'max:5120'],
            'mission_image' => ['nullable', 'image', 'max:5120'],
            'vision_image' => ['nullable', 'image', 'max:5120'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
        ]);

        $content = SiteContent::query()->firstOrCreate(
            ['id' => 1],
            SiteContent::defaults(),
        );

        $payload = [
            'mission' => trim($validated['mission']),
            'vision' => trim($validated['vision']),
            'contact_email' => trim((string) ($validated['contact_email'] ?? '')),
            'contact_phone' => trim((string) ($validated['contact_phone'] ?? '')),
            'facebook_url' => trim((string) ($validated['facebook_url'] ?? '')),
            'twitter_url' => trim((string) ($validated['twitter_url'] ?? '')),
            'instagram_url' => trim((string) ($validated['instagram_url'] ?? '')),
            'youtube_url' => trim((string) ($validated['youtube_url'] ?? '')),
        ];

        if ($this->logo instanceof TemporaryUploadedFile) {
            if ($content->logo_path && Storage::disk('public')->exists($content->logo_path)) {
                Storage::disk('public')->delete($content->logo_path);
            }

            $payload['logo_path'] = $this->logo->store('branding', 'public');
        }

        $content->update($payload);

        $this->storePageImage(PageImage::KEY_HERO, $this->hero_image);
        $this->storePageImage(PageImage::KEY_MISSION, $this->mission_image);
        $this->storePageImage(PageImage::KEY_VISION, $this->vision_image);

        $this->reset('logo', 'hero_image', 'mission_image', 'vision_image');
        $this->refreshPreviewUrls();

        session()->flash('status', 'Contenido e imagenes actualizados correctamente.');
    }

    private function storePageImage(string $key, $file): void
    {
        if (! $file instanceof TemporaryUploadedFile) {
            return;
        }

        $pageImage = PageImage::query()->firstOrCreate(
            ['key' => $key],
            ['path' => ''],
        );

        if ($pageImage->path && Storage::disk('public')->exists($pageImage->path)) {
            Storage::disk('public')->delete($pageImage->path);
        }

        $pageImage->path = $file->store('page', 'public');
        $pageImage->save();
    }

    private function refreshPreviewUrls(): void
    {
        $defaults = PageImage::defaultUrls();

        $content = SiteContent::query()->first();
        $this->logoPreviewUrl = ($content && $content->logo_path)
            ? asset('storage/'.$content->logo_path)
            : asset('logos/transmontaje.png');

        $storedImages = PageImage::query()
            ->whereIn('key', PageImage::keys())
            ->pluck('path', 'key');

        $heroPath = trim((string) ($storedImages[PageImage::KEY_HERO] ?? ''));
        $missionPath = trim((string) ($storedImages[PageImage::KEY_MISSION] ?? ''));
        $visionPath = trim((string) ($storedImages[PageImage::KEY_VISION] ?? ''));

        $this->heroPreviewUrl = $heroPath !== '' ? asset('storage/'.$heroPath) : $defaults[PageImage::KEY_HERO];
        $this->missionPreviewUrl = $missionPath !== '' ? asset('storage/'.$missionPath) : $defaults[PageImage::KEY_MISSION];
        $this->visionPreviewUrl = $visionPath !== '' ? asset('storage/'.$visionPath) : $defaults[PageImage::KEY_VISION];
    }

    public function render()
    {
        return view('livewire.content-management-form');
    }
}
