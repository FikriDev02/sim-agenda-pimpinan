<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agenda_requests', function (Blueprint $table) {
            $table->string('location')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('agenda_requests')->whereNull('location')->exists()) {
            throw new \RuntimeException(
                'Rollback tidak dapat dilakukan karena masih terdapat permohonan tanpa lokasi.'
            );
        }

        Schema::table('agenda_requests', function (Blueprint $table) {
            $table->string('location')->nullable(false)->change();
        });
    }
};
