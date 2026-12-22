<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            // Akun pemilik bersifat opsional, lihat Q8 di PRD.
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name')->unique();
            $table->string('city');
            $table->unsignedSmallInteger('total_units');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
