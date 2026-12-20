<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 3)->unique();        // A, B, C ... awalan nomor antrean
            $table->string('nama', 100)->unique();
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('durasi_menit')->default(15); // dasar estimasi
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_layanan');
    }
};