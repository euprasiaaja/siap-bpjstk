<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedSmallInteger('kuota');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['jenis_layanan_id', 'tanggal', 'jam_mulai']);
            $table->index(['tanggal', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_layanan');
    }
};