<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class);
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(PostImage::class)
            ->where('is_embedded', false)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    protected function contenido(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): string => (string) ($attributes['content'] ?? ''),
            set: fn (string $value): array => ['content' => $value],
        );
    }
}
