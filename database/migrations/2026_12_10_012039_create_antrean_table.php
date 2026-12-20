<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrean', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_antrean', 10);                  // A-001
            $table->unsignedSmallInteger('nomor_urut');
            $table->string('kode_qr', 64)->unique();              // token acak untuk QR

            $table->foreignId('jadwal_layanan_id')->constrained('jadwal_layanan')->restrictOnDelete();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->restrictOnDelete();
            $table->date('tanggal_kunjungan');

            $table->foreignId('peserta_id')->nullable()->constrained('peserta')->nullOnDelete();
            $table->string('nama_pengunjung', 150)->nullable();   // antrean langsung tanpa akun
            $table->string('no_hp_pengunjung', 20)->nullable();

            $table->enum('sumber', ['online', 'langsung'])->default('online');
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('dilayani_oleh')->nullable()->constrained('pegawai')->nullOnDelete();

            $table->enum('status', [
                'menunggu', 'dipanggil', 'sedang_dilayani',
                'selesai', 'dilewati', 'dibatalkan',
            ])->default('menunggu');

            $table->time('estimasi_waktu')->nullable();           // perkiraan, bukan jaminan
            $table->timestamp('divalidasi_at')->nullable();       // QR discan
            $table->timestamp('dipanggil_at')->nullable();
            $table->timestamp('mulai_dilayani_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->timestamp('dibatalkan_at')->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();

            // nomor unik per jenis layanan per hari
            $table->unique(['jenis_layanan_id', 'tanggal_kunjungan', 'nomor_urut'], 'antrean_nomor_unik');
            $table->index(['jadwal_layanan_id', 'status']);
            $table->index(['tanggal_kunjungan', 'status']);
            $table->index(['peserta_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrean');
    }
};