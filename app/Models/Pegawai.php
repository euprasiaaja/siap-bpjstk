<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = ['user_id', 'nip', 'jabatan', 'no_hp', 'loket_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function loket(): BelongsTo
    {
        return $this->belongsTo(Loket::class);
    }

    public function pengaduanDitugaskan(): HasMany
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function antreanDilayani(): HasMany
    {
        return $this->hasMany(Antrean::class, 'dilayani_oleh');
    }

    /** Daftar ID jenis layanan aktif yang dilayani oleh loket tempat pegawai ini bertugas. */
    public function jenisLayananIds(): array
    {
        $loket = $this->loket;
        if (! $loket || ! $loket->is_active) {
            return [];
        }

        return $loket->jenisLayanan()
            ->where('jenis_layanan.is_active', true)
            ->pluck('jenis_layanan.id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /** Memeriksa apakah pegawai berhak melayani jenis layanan tertentu sesuai loketnya. */
    public function melayaniJenisLayanan(int $jenisLayananId): bool
    {
        $loket = $this->loket;
        if (! $loket || ! $loket->is_active) {
            return false;
        }

        return $loket->jenisLayanan()
            ->where('jenis_layanan.id', $jenisLayananId)
            ->where('jenis_layanan.is_active', true)
            ->exists();
    }
}
