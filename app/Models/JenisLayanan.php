<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisLayanan extends Model
{
    protected $table = 'jenis_layanan';

    protected $fillable = ['kode', 'nama', 'deskripsi', 'durasi_menit', 'is_active'];

    protected $attributes = [
        'durasi_menit' => 15,
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalLayanan::class);
    }

    public function antrean(): HasMany
    {
        return $this->hasMany(Antrean::class);
    }

    public function loket(): BelongsToMany
    {
        return $this->belongsToMany(Loket::class, 'loket_jenis_layanan')->withTimestamps();
    }

    public function templateSesi(): HasMany
    {
        return $this->hasMany(TemplateSesiJadwal::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}
