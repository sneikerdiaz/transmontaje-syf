<?php

namespace App\Models;

use App\Services\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectImage extends Model
{
    public const COLLECTION_PORTADA = 'portada';

    public const COLLECTION_PROCESO = 'proceso';

    public const COLLECTION_RESULTADO = 'resultado';

    /** @var list<string> */
    public const COLLECTIONS = [
        self::COLLECTION_PORTADA,
        self::COLLECTION_PROCESO,
        self::COLLECTION_RESULTADO,
    ];

    /** @var list<string> */
    public const GALLERY_COLLECTIONS = [
        self::COLLECTION_PROCESO,
        self::COLLECTION_RESULTADO,
    ];

    protected $fillable = [
        'project_id',
        'collection',
        'path',
        'original_name',
        'sort_order',
        'is_cover',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_cover' => 'boolean',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function getUrlAttribute(): string
    {
        return app(MediaStorage::class)->url($this->path);
    }

    public function isExternal(): bool
    {
        return app(MediaStorage::class)->isExternal($this->path);
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
