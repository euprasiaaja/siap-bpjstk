<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalLayanan extends Model
{
    protected $table = 'jadwal_layanan';

    protected $fillable = [
        'jenis_layanan_id',
        'tanggal',
        'nama_sesi',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'is_active',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'kuota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class);
    }

    public function antrean(): HasMany
    {
        return $this->hasMany(Antrean::class);
    }

    /** Jumlah antrean yang memakai kuota (semua kecuali dibatalkan). */
    public function terpakai(): int
    {
        return $this->antrean()->where('status', '!=', 'dibatalkan')->count();
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->terpakai());
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}
