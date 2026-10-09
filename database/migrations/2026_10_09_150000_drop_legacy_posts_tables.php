<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Elimina el módulo de blog/posts, que dejó de ser necesario para el sitio.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('post_images');
        Schema::dropIfExists('posts');
    }

    public function down(): void
    {
        // No se recrea: el módulo se retiró del proyecto.
    }
};