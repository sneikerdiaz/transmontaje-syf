<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('job-board:purge-expired', function () {
    if (! \Illuminate\Support\Facades\Schema::hasTable('job_applications')) {
        return;
    }
    $deleted = \App\Models\JobApplication::query()->where('expires_at', '<=', now())->delete();
    $this->info('Solicitudes caducadas eliminadas: '.$deleted);
})->purpose('Eliminar solicitudes caducadas, sin registrar datos personales');

\Illuminate\Support\Facades\Schedule::command('job-board:purge-expired')->hourly()->withoutOverlapping();
