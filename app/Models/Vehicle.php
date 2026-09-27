<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'marca',
        'modelo',
        'año',
        'color',
        'precio',
        'transmision',
        'motor',
        'detalles',
    ];

    protected function casts(): array
    {
        return [
            'año' => 'integer',
            'precio' => 'decimal:2',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}