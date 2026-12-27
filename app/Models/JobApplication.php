<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class JobApplication extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'profile_type', 'speciality', 'area',
        'availability', 'consented_at', 'expires_at', 'notice_version',
    ];

    protected $casts = ['consented_at' => 'datetime', 'expires_at' => 'datetime'];

    public const NOTICE_VERSION = '2026-12-27-v1';

    public static function registrationEnabled(): bool
    {
        $contact = config('job_board.privacy_contact');
        $days = config('job_board.retention_days');
        return config('job_board.enabled') === true
            && is_string($contact) && filter_var($contact, FILTER_VALIDATE_EMAIL) !== false
            && is_int($days) && $days >= 30 && $days <= 365;
    }

    public function scopeUnexpired(Builder $query): Builder
    {
        return $query->where('expires_at', '>', now());
    }
}
