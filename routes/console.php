<?php

use App\Models\JobApplication;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('job-board:purge-expired', function () {
    if (! Schema::hasTable('job_applications')) {
        return;
    }
    $deleted = JobApplication::query()->where('expires_at', '<=', now())->delete();
    // Si la purga se interrumpe, el registro público deja de admitir altas.
    // Usar caché persistente compartida entre scheduler y proceso web.
    Cache::put(JobApplication::PURGE_HEARTBEAT, true, now()->addHours(2));
    $this->info('Solicitudes caducadas eliminadas: '.$deleted);
})->purpose('Eliminar solicitudes caducadas, sin registrar datos personales');

Schedule::command('job-board:purge-expired')->hourly()->withoutOverlapping();
