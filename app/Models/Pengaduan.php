<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';

    public const STATUS = [
        'baru' => 'Baru',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diproses' => 'Diproses',
        'menunggu_peserta' => 'Menunggu Peserta',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public const STATUS_VERIFIKASI_ADMIN = ['baru', 'menunggu_verifikasi'];
    public const STATUS_PENANGANAN_PEGAWAI = ['diproses', 'menunggu_peserta'];

    protected $fillable = [
        'nomor_tiket', 'peserta_id', 'nama_pelapor', 'no_hp_pelapor', 'kategori_id',
        'judul', 'deskripsi', 'status', 'sumber', 'dibuat_oleh',
        'diverifikasi_oleh', 'diverifikasi_at',
        'pegawai_id', 'ditugaskan_at', 'selesai_at', 'alasan_penolakan',
    ];

    protected $attributes = [
        'status' => 'baru',
        'sumber' => 'online',
    ];

    protected function casts(): array
    {
        return [
            'diverifikasi_at' => 'datetime',
            'ditugaskan_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPengaduan::class, 'kategori_id');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(LampiranPengaduan::class);
    }

    public function tanggapan(): HasMany
    {
        return $this->hasMany(Tanggapan::class)->oldest();
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPengaduan::class)->oldest();
    }

    public function penilaian(): HasOne
    {
        return $this->hasOne(Penilaian::class);
    }

    public function bisaDiverifikasi(): bool
    {
        return in_array($this->status, self::STATUS_VERIFIKASI_ADMIN, true);
    }

    public function bisaDitanganiPegawai(): bool
    {
        return in_array($this->status, self::STATUS_PENANGANAN_PEGAWAI, true);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    /** Warna badge: hijau = berhasil, kuning = menunggu, merah = ditolak. */
    public function getStatusWarnaAttribute(): string
    {
        return match ($this->status) {
            'selesai' => 'green',
            'ditolak' => 'red',
            'diproses' => 'blue',
            default => 'yellow',
        };
    }

    public function getNamaPemohonAttribute(): string
    {
        return $this->peserta?->user?->name ?? $this->nama_pelapor ?? '-';
    }
}
