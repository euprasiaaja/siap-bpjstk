<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasUser;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    private const KUNCI = [
        'toleransi_terlambat_menit',
        'batas_pembatalan_jam',
        'maks_reservasi_aktif_per_hari',
        'jarak_pesan_antrean_hari',
        'maks_lampiran',
        'maks_ukuran_lampiran_kb',
    ];

    public function index()
    {
        $pengaturan = Pengaturan::whereIn('kunci', self::KUNCI)->get()->keyBy('kunci');

        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'toleransi_terlambat_menit' => ['required', 'integer', 'between:0,120'],
            'batas_pembatalan_jam' => ['required', 'integer', 'between:0,48'],
            'maks_reservasi_aktif_per_hari' => ['required', 'integer', 'between:1,10'],
            'jarak_pesan_antrean_hari' => ['required', 'integer', 'between:1,90'],
            'maks_lampiran' => ['required', 'integer', 'between:1,10'],
            'maks_ukuran_lampiran_kb' => ['required', 'integer', 'between:256,10240'],
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'between' => ':attribute harus bernilai antara :min sampai :max.',
        ]);

        foreach (self::KUNCI as $kunci) {
            Pengaturan::simpan($kunci, $data[$kunci]);
        }

        AktivitasUser::catat('ubah_pengaturan', 'Admin memperbarui pengaturan sistem');

        return back()->with('status', 'Pengaturan sistem berhasil disimpan.');
    }
}
