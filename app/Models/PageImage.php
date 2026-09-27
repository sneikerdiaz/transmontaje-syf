<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageImage extends Model
{
    public const KEY_HERO = 'hero';
    public const KEY_MISSION = 'mission';
    public const KEY_VISION = 'vision';

    protected $fillable = [
        'key',
        'path',
    ];

    /**
     * @return array<int, string>
     */
    public static function keys(): array
    {
        return [
            self::KEY_HERO,
            self::KEY_MISSION,
            self::KEY_VISION,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function defaultUrls(): array
    {
        return [
            self::KEY_HERO => 'https://dummyimage.com/1920x1080/e2e8f0/334155.png&text=Sube+imagen+de+Hero',
            self::KEY_MISSION => 'https://dummyimage.com/1200x900/e2e8f0/334155.png&text=Sube+imagen+de+Mision',
            self::KEY_VISION => 'https://dummyimage.com/1200x900/e2e8f0/334155.png&text=Sube+imagen+de+Vision',
        ];
    }
}
