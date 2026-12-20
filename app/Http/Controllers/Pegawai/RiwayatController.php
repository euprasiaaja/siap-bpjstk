<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $pegawai = auth()->user()->pegawai;
        abort_unless($pegawai, 403, 'Profil pegawai tidak ditemukan.');

        $tanggal = $request->query('tanggal');

        $antrean = $pegawai->antreanDilayani()
            ->with(['jenisLayanan', 'jadwal', 'peserta.user', 'loket'])
            ->whereIn('status', ['selesai', 'dilewati'])
            ->when($tanggal, fn ($q) => $q->whereDate('tanggal_kunjungan', $tanggal))
            ->orderByDesc('tanggal_kunjungan')
            ->latest('id')
            ->paginate(10, ['*'], 'antrean_page')
            ->withQueryString();

        $pengaduan = $pegawai->pengaduanDitugaskan()
            ->with(['kategori', 'peserta.user'])
            ->where('status', 'selesai')
            ->when($tanggal, fn ($q) => $q->whereDate('selesai_at', $tanggal))
            ->latest('selesai_at')
            ->paginate(10, ['*'], 'pengaduan_page')
            ->withQueryString();

        return view('pegawai.riwayat.index', compact('antrean', 'pengaduan', 'tanggal'));
    }
}
