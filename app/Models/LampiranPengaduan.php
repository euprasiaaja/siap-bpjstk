<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LampiranPengaduan extends Model
{
    protected $table = 'lampiran_pengaduan';

    protected $fillable = ['pengaduan_id', 'nama_asli', 'path', 'mime_type', 'ukuran'];

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }
}