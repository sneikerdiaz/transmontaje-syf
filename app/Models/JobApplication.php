<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class JobApplication extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'profile_type', 'speciality', 'area',
        'availability', 'consented_at', 'expires_at', 'notice_version',
    ];

    protected $casts = ['consented_at' => 'datetime', 'expires_at' => 'datetime'];

    public const NOTICE_VERSIONS = [
        'autonomo' => '2026-12-27-v2-autonomo',
        'profesional' => '2026-12-27-v2-empleo',
    ];

    public const PURGE_HEARTBEAT = 'job-board:purge:last-success';

    public static function canManage(?User $user): bool
    {
        return $user !== null
            && $user->hasAnyRole(config('job_board.roles'))
            && $user->permissions()->where('name', config('job_board.permission'))
                ->where('guard_name', 'web')->exists();
    }

    public static function registrationEnabled(): bool
    {
        $contact = config('job_board.privacy_contact');
        $days = config('job_board.retention_days');
        if (config('job_board.enabled') !== true
            || config('job_board.legal_review_approved') !== true
            || ! is_string($contact) || filter_var($contact, FILTER_VALIDATE_EMAIL) === false
            || $days !== 180) {
            return false;
        }
        try {
            return Cache::has(self::PURGE_HEARTBEAT);
        } catch (\Throwable) {
            // Si la comprobación no funciona, cerrar altas sin romper la página.
            return false;
        }
    }

    public function scopeUnexpired(Builder $query): Builder
    {
        return $query->where('expires_at', '>', now());
    }
}
