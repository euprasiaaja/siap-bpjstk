<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Antrean extends Model
{
    protected $table = 'antrean';

    public const STATUS = [
        'menunggu' => 'Menunggu',
        'dipanggil' => 'Dipanggil',
        'sedang_dilayani' => 'Sedang Dilayani',
        'selesai' => 'Selesai',
        'dilewati' => 'Dilewati',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const TRANSISI_PEGAWAI = [
        'menunggu' => ['dipanggil', 'dilewati'],
        'dipanggil' => ['sedang_dilayani', 'dilewati'],
        'sedang_dilayani' => ['selesai'],
        'dilewati' => ['dipanggil', 'sedang_dilayani'],
    ];

    protected $fillable = [
        'nomor_antrean', 'nomor_urut', 'kode_qr', 'jadwal_layanan_id', 'jenis_layanan_id',
        'tanggal_kunjungan', 'peserta_id', 'nama_pengunjung', 'no_hp_pengunjung', 'sumber',
        'dibuat_oleh', 'dilayani_oleh', 'loket_id', 'status', 'estimasi_waktu', 'divalidasi_at',
        'dipanggil_at', 'mulai_dilayani_at', 'selesai_at', 'dibatalkan_at', 'catatan',
    ];

    protected $attributes = [
        'sumber' => 'online',
        'status' => 'menunggu',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'divalidasi_at' => 'datetime',
            'dipanggil_at' => 'datetime',
            'mulai_dilayani_at' => 'datetime',
            'selesai_at' => 'datetime',
            'dibatalkan_at' => 'datetime',
        ];
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalLayanan::class, 'jadwal_layanan_id');
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class);
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'dilayani_oleh');
    }

    public function loket(): BelongsTo
    {
        return $this->belongsTo(Loket::class);
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatAntrean::class)->oldest();
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(Penilaian::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusWarnaAttribute(): string
    {
        return match ($this->status) {
            'selesai' => 'green',
            'dibatalkan', 'dilewati' => 'red',
            'dipanggil', 'sedang_dilayani' => 'blue',
            default => 'yellow',
        };
    }

    public function getNamaPemilikAttribute(): string
    {
        return $this->peserta?->user?->name ?? $this->nama_pengunjung ?? '-';
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal_kunjungan', today());
    }

    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['menunggu', 'dipanggil', 'sedang_dilayani']);
    }
}
