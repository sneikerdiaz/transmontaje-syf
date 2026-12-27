<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 254);
            $table->string('phone', 32)->nullable();
            $table->string('profile_type', 30);
            $table->string('speciality', 120);
            $table->string('area', 120);
            $table->string('availability', 30);
            $table->timestamp('consented_at');
            $table->timestamp('expires_at')->index();
            $table->string('notice_version', 24);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
