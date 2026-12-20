<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket', 20)->unique();   // PGD-YYYYMMDD-001

            $table->foreignId('peserta_id')->nullable()->constrained('peserta')->nullOnDelete();
            $table->string('nama_pelapor', 150)->nullable();   // untuk pengaduan langsung tanpa akun
            $table->string('no_hp_pelapor', 20)->nullable();

            $table->foreignId('kategori_id')->constrained('kategori_pengaduan')->restrictOnDelete();
            $table->string('judul', 200);
            $table->text('deskripsi');

            $table->enum('status', [
                'baru', 'menunggu_verifikasi', 'diproses',
                'menunggu_peserta', 'selesai', 'ditolak',
            ])->default('baru');
            $table->enum('sumber', ['online', 'langsung'])->default('online');

            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('pegawai_id')->nullable()->constrained('pegawai')->nullOnDelete(); // ditugaskan ke
            $table->timestamp('ditugaskan_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->text('alasan_penolakan')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['peserta_id', 'status']);
            $table->index(['pegawai_id', 'status']);
            $table->index('kategori_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};