<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('press_notes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('media_name');
            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->nullOnDelete();
            $table->date('published_at');
            $table->text('summary')->nullable();
            $table->string('external_url');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('press_notes');
    }
};