<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('add_farmers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('variety', 255)->nullable();
            $table->string('unit', 30);
            $table->string('phone', 10);
            $table->string('location',255)->nullable();
            $table->decimal('quantity', 10,2)->default(0);
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_farmers');
    }
};
