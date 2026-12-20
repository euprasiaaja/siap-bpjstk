<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPengaduan extends Model
{
    protected $table = 'riwayat_pengaduan';

    protected $fillable = ['pengaduan_id', 'user_id', 'status_lama', 'status_baru', 'keterangan'];

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}