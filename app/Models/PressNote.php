<?php

namespace App\Models;

use App\Services\MediaStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;

class PressNote extends Model
{
    protected $fillable = [
        'title',
        'media_name',
        'project_id',
        'published_at',
        'summary',
        'external_url',
        'document_path',
        'document_original_name',
        'document_size',
    ];

    protected $casts = [
        'published_at' => 'date',
        'document_size' => 'integer',
    ];

    protected static function booted(): void
    {
        static::deleted(function (PressNote $note): void {
            if (filled($note->document_path)) {
                app(MediaStorage::class)->deleteIfUnreferenced($note->document_path);
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function hasDocument(): bool
    {
        return filled($this->document_path);
    }

    public function hasExternalUrl(): bool
    {
        return filled($this->external_url);
    }

    public function documentUrl(): ?string
    {
        return $this->hasDocument()
            ? app(MediaStorage::class)->publicUrl($this->document_path)
            : null;
    }

    public function documentSizeForHumans(): ?string
    {
        if ($this->document_size === null) {
            return null;
        }

        return Number::fileSize($this->document_size, precision: 1);
    }
}
