<?php

namespace App\Livewire\Concerns;

trait AuthorizesAdmin
{
    /**
     * /livewire/update no pasa por el middleware role: autorizamos aquí.
     */
    public function boot(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->hasAnyRole(['Administrador', 'admin']),
            403,
        );
    }
}
