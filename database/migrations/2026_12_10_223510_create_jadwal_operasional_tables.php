<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_layanan', function (Blueprint $table) {
            $table->string('nama_sesi', 50)->nullable()->after('tanggal');
        });

        Schema::create('jadwal_operasional', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('hari_ke')->unique(); // 1 = Senin .. 7 = Minggu (ISO-8601)
            $table->string('nama_hari', 20);
            $table->boolean('is_operasional')->default(false);
            $table->boolean('is_jumat')->default(false);
            $table->timestamps();
        });

        Schema::create('template_sesi_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_layanan_id')->nullable()->constrained('jenis_layanan')->cascadeOnDelete();
            $table->enum('tipe_hari', ['reguler', 'jumat'])->default('reguler');
            $table->string('nama_sesi', 50);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedSmallInteger('kuota_default')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['tipe_hari', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_sesi_jadwal');
        Schema::dropIfExists('jadwal_operasional');

        Schema::table('jadwal_layanan', function (Blueprint $table) {
            $table->dropColumn('nama_sesi');
        });
    }
};
