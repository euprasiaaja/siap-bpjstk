<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplateSesiJadwal extends Model
{
    protected $table = 'template_sesi_jadwal';

    public const TIPE_REGULER = 'reguler';
    public const TIPE_JUMAT = 'jumat';

    protected $fillable = [
        'jenis_layanan_id',
        'tipe_hari',
        'nama_sesi',
        'jam_mulai',
        'jam_selesai',
        'kuota_default',
        'is_active',
    ];

    protected $attributes = [
        'tipe_hari' => self::TIPE_REGULER,
        'kuota_default' => 10,
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'kuota_default' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}
