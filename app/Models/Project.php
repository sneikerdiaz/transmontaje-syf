<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'municipality',
        'province',
        'status',
        'contracting_administration',
        'year',
        'contract_data',
        'scope_of_works',
        'description',
        'cover_image',
        'gallery_proceso',
        'gallery_resultado',
        'sort_order',
    ];

    protected $casts = [
        'gallery_proceso' => 'array',
        'gallery_resultado' => 'array',
    ];

    public function pressNotes(): HasMany
    {
        return $this->hasMany(PressNote::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function coverUrl(): Attribute
    {
        return Attribute::get(fn (): string => (string) ($this->cover_image !== '' && $this->cover_image !== null
            ? $this->cover_image
            : 'https://dummyimage.com/1200x760/12365a/f3f5f7.png&text=Obra+Publica'));
    }
}