<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rent_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            // Format YYYY-MM, misalnya 2026-12. Laporan tidak punya tanggal, hanya bulan.
            $table->char('period_month', 7)->index();
            $table->unsignedSmallInteger('occupied_units');
            // Rupiah bulat, tanpa desimal.
            $table->unsignedBigInteger('rent_collected');
            $table->unsignedBigInteger('rent_outstanding');
            $table->string('status', 10)->default('draft');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['property_id', 'period_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rent_reports');
    }
};
