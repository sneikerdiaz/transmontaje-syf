<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Elimina la tabla `vehicles` (inventario de coches heredado de Urban Drive).
     * Idempotente: si no existe, no falla. Antes quita la FK de `vehicle_images`
     * para poder borrar `vehicles`. NO toca `works` ni `vehicle_images`.
     */
    public function up(): void
    {
        if (Schema::hasTable('vehicle_images') && Schema::hasColumn('vehicle_images', 'vehicle_id')) {
            Schema::table('vehicle_images', function (Blueprint $table) {
                $table->dropForeign(['vehicle_id']);
                $table->dropColumn('vehicle_id');
            });
        }

        Schema::dropIfExists('vehicles');
    }

    public function down(): void
    {
        // La tabla `vehicles` se elimina definitivamente; no se recrea.
    }
};
