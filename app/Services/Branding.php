<?php

namespace App\Services;

use App\Models\SiteContent;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Branding
{
    private bool $resolved = false;

    private ?string $logoUrl = null;

    public function __construct(private readonly MediaStorage $media) {}

    public function logoUrl(): string
    {
        if ($this->resolved) {
            return (string) $this->logoUrl;
        }

        $this->resolved = true;
        $this->logoUrl = asset('logos/transmontaje.png');

        try {
            if (! Schema::hasTable('site_contents') || ! Schema::hasColumn('site_contents', 'logo_path')) {
                return $this->logoUrl;
            }

            $path = trim((string) SiteContent::query()->value('logo_path'));

            if ($path !== '' && Storage::disk($this->media->disk())->exists($path)) {
                $this->logoUrl = $this->media->url($path);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return (string) $this->logoUrl;
    }
}
