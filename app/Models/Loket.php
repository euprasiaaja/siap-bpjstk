<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loket extends Model
{
    protected $table = 'loket';

    protected $fillable = ['nama', 'keterangan', 'is_active'];

    protected $attributes = [
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function jenisLayanan(): BelongsToMany
    {
        return $this->belongsToMany(JenisLayanan::class, 'loket_jenis_layanan')->withTimestamps();
    }

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class);
    }

    public function antrean(): HasMany
    {
        return $this->hasMany(Antrean::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}
