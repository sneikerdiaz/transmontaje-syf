<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageImage extends Model
{
    public const KEY_HERO = 'hero';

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
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function defaultUrls(): array
    {
        return [
            self::KEY_HERO => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80',
        ];
    }
}
