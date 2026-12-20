<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Antrean;

class DashboardController extends Controller
{
    public function index()
    {
        $pegawai = auth()->user()->pegawai?->load('loket.jenisLayanan');
        abort_unless($pegawai, 403, 'Profil pegawai tidak ditemukan.');

        $layananIds = $pegawai->jenisLayananIds();

        $antreanQuery = Antrean::hariIni()
            ->when(
                count($layananIds) > 0,
                fn ($q) => $q->whereIn('jenis_layanan_id', $layananIds),
                fn ($q) => $q->whereRaw('1 = 0')
            );

        $pengaduanAktif = $pegawai->pengaduanDitugaskan()
            ->whereIn('status', ['diproses', 'menunggu_peserta'])
            ->count();

        $pengaduanSelesai = $pegawai->pengaduanDitugaskan()
            ->where('status', 'selesai')
            ->count();

        return view('pegawai.dashboard', [
            'pegawai' => $pegawai,
            'pengaduanAktif' => $pengaduanAktif,
            'pengaduanSelesai' => $pengaduanSelesai,
            'antreanMenunggu' => (clone $antreanQuery)->where('status', 'menunggu')->count(),
            'antreanSelesaiHariIni' => $pegawai->antreanDilayani()->hariIni()->where('status', 'selesai')->count(),
            'tugasTerbaru' => $pegawai->pengaduanDitugaskan()
                ->with(['kategori', 'peserta.user'])
                ->whereIn('status', ['diproses', 'menunggu_peserta'])
                ->latest()
                ->take(5)
                ->get(),
            'antreanBerikutnya' => (clone $antreanQuery)
                ->with(['jenisLayanan', 'jadwal', 'peserta.user'])
                ->whereIn('status', ['menunggu', 'dipanggil', 'sedang_dilayani'])
                ->orderBy('nomor_urut')
                ->take(6)
                ->get(),
        ]);
    }
}
