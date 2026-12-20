<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('peserta')->cascadeOnDelete();
            $table->foreignId('pengaduan_id')->nullable()->unique()->constrained('pengaduan')->cascadeOnDelete();
            $table->foreignId('antrean_id')->nullable()->unique()->constrained('antrean')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');   // 1-5, divalidasi di Form Request
            $table->text('komentar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};