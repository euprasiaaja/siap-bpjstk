<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loket', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50)->unique();
            $table->string('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('loket_jenis_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loket_id')->constrained('loket')->cascadeOnDelete();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['loket_id', 'jenis_layanan_id'], 'loket_layanan_unik');
        });

        Schema::table('pegawai', function (Blueprint $table) {
            $table->foreignId('loket_id')->nullable()->after('no_hp')->constrained('loket')->nullOnDelete();
        });

        Schema::table('antrean', function (Blueprint $table) {
            $table->foreignId('loket_id')->nullable()->after('dilayani_oleh')->constrained('loket')->nullOnDelete();
        });

        // Pindahkan data teks loket yang sudah ada ke tabel loket agar data lama tetap terjaga.
        if (Schema::hasColumn('pegawai', 'loket')) {
            $rows = DB::table('pegawai')->whereNotNull('loket')->where('loket', '!=', '')->get();
            foreach ($rows as $row) {
                $loketId = DB::table('loket')->where('nama', $row->loket)->value('id');
                if (! $loketId) {
                    $loketId = DB::table('loket')->insertGetId([
                        'nama' => $row->loket,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                DB::table('pegawai')->where('id', $row->id)->update(['loket_id' => $loketId]);
            }

            Schema::table('pegawai', function (Blueprint $table) {
                $table->dropColumn('loket');
            });
        }
    }

    public function down(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            $table->string('loket', 30)->nullable()->after('no_hp');
        });

        $rows = DB::table('pegawai')
            ->join('loket', 'pegawai.loket_id', '=', 'loket.id')
            ->select('pegawai.id', 'loket.nama')
            ->get();

        foreach ($rows as $row) {
            DB::table('pegawai')->where('id', $row->id)->update(['loket' => $row->nama]);
        }

        Schema::table('antrean', function (Blueprint $table) {
            $table->dropConstrainedForeignId('loket_id');
        });

        Schema::table('pegawai', function (Blueprint $table) {
            $table->dropConstrainedForeignId('loket_id');
        });

        Schema::dropIfExists('loket_jenis_layanan');
        Schema::dropIfExists('loket');
    }
};
