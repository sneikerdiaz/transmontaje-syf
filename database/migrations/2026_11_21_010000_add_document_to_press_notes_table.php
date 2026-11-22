<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('press_notes', function (Blueprint $table) {
            $table->string('external_url')->nullable()->change();
            $table->string('document_path', 2048)->nullable()->after('external_url');
            $table->string('document_original_name')->nullable()->after('document_path');
            $table->unsignedBigInteger('document_size')->nullable()->after('document_original_name');
        });
    }

    public function down(): void
    {
        DB::table('press_notes')
            ->whereNull('external_url')
            ->update(['external_url' => '']);

        Schema::table('press_notes', function (Blueprint $table) {
            $table->string('external_url')->nullable(false)->change();
            $table->dropColumn(['document_path', 'document_original_name', 'document_size']);
        });
    }
};
