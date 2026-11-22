<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('collection', 20);
            $table->string('path', 2048);
            $table->string('original_name')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_cover')->default(false);
            $table->timestamps();

            $table->index(['project_id', 'collection', 'sort_order'], 'project_images_collection_order_index');
            $table->index(['project_id', 'is_cover'], 'project_images_cover_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_images');
    }
};
