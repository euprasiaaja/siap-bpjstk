<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = ['kunci', 'nilai', 'keterangan'];

    public static function ambil(string $kunci, mixed $default = null): mixed
    {
        return Cache::rememberForever("pengaturan.$kunci", fn () =>
            static::where('kunci', $kunci)->value('nilai') ?? $default
        );
    }

    public static function simpan(string $kunci, mixed $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => (string) $nilai]);
        Cache::forget("pengaturan.$kunci");
    }
}