<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ekskul_id')->constrained('ekskuls')->cascadeOnDelete();
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwal_ekskuls')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->boolean('present')->default(false);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['ekskul_id', 'jadwal_id', 'user_id', 'tanggal'], 'absensi_unique_per_class');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};