<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type');
            $table->string('municipality');
            $table->string('province');
            $table->string('status');
            $table->string('contracting_administration');
            $table->string('year');
            $table->text('scope_of_works');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('gallery_proceso')->nullable();
            $table->json('gallery_resultado')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};