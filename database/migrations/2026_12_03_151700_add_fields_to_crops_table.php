<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crops', function (Blueprint $table) {
            $table->string('name')->nullable()->unique();
            $table->string('description', 1000)->nullable();
        });
    }

    public function down(): void
    {
        if (DB::table('crops')->whereNotNull('name')->orWhereNotNull('description')->exists()) {
            throw new RuntimeException('Cannot remove crop fields while crop data exists.');
        }

        Schema::table('crops', function (Blueprint $table) {
            $table->dropColumn(['name', 'description']);
        });
    }
};
