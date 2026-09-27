<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PressNote extends Model
{
    protected $fillable = [
        'title',
        'media_name',
        'project_id',
        'published_at',
        'summary',
        'external_url',
    ];

    protected $casts = [
        'published_at' => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}