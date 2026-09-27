<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Work extends Model
{
    protected $fillable = [
        'titulo',
        'descripcion',
        'tipo',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(WorkImage::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
