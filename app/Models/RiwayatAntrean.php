<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatAntrean extends Model
{
    protected $table = 'riwayat_antrean';

    protected $fillable = ['antrean_id', 'user_id', 'status_lama', 'status_baru', 'keterangan'];

    public function antrean(): BelongsTo
    {
        return $this->belongsTo(Antrean::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}