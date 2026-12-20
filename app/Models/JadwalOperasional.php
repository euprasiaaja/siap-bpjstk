<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalOperasional extends Model
{
    protected $table = 'jadwal_operasional';

    protected $fillable = ['hari_ke', 'nama_hari', 'is_operasional', 'is_jumat'];

    protected function casts(): array
    {
        return [
            'hari_ke' => 'integer',
            'is_operasional' => 'boolean',
            'is_jumat' => 'boolean',
        ];
    }

    public function scopeOperasional($query)
    {
        return $query->where('is_operasional', true);
    }
}
