<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Pengaduan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $mulai = today()->subDays(6);

        $pengaduanPerHari = Pengaduan::where('created_at', '>=', $mulai->copy()->startOfDay())
            ->get(['created_at'])
            ->groupBy(fn ($p) => $p->created_at->toDateString());

        $antreanPerHari = Antrean::whereDate('tanggal_kunjungan', '>=', $mulai->toDateString())
            ->whereDate('tanggal_kunjungan', '<=', today()->toDateString())
            ->get(['tanggal_kunjungan'])
            ->groupBy(fn ($a) => $a->tanggal_kunjungan->toDateString());

        $labelGrafik = [];
        $dataGrafikPengaduan = [];
        $dataGrafikAntrean = [];

        for ($i = 6; $i >= 0; $i--) {
            $tgl = today()->subDays($i);
            $key = $tgl->toDateString();
            $labelGrafik[] = $tgl->translatedFormat('d M');
            $dataGrafikPengaduan[] = $pengaduanPerHari->get($key)?->count() ?? 0;
            $dataGrafikAntrean[] = $antreanPerHari->get($key)?->count() ?? 0;
        }

        return view('admin.dashboard', [
            'totalPeserta' => User::where('role', User::ROLE_PESERTA)->count(),
            'totalPengaduan' => Pengaduan::count(),
            'pengaduanBaru' => Pengaduan::whereIn('status', ['baru', 'menunggu_verifikasi'])->count(),
            'pengaduanDiproses' => Pengaduan::whereIn('status', ['diproses', 'menunggu_peserta'])->count(),
            'pengaduanSelesai' => Pengaduan::where('status', 'selesai')->count(),
            'antreanHariIni' => Antrean::hariIni()->where('status', '!=', 'dibatalkan')->count(),
            'labelGrafik' => $labelGrafik,
            'dataGrafikPengaduan' => $dataGrafikPengaduan,
            'dataGrafikAntrean' => $dataGrafikAntrean,
            'pengaduanTerbaru' => Pengaduan::with(['kategori', 'peserta.user'])->latest()->take(5)->get(),
            'antreanTerbaru' => Antrean::with(['jenisLayanan', 'jadwal', 'peserta.user'])->latest()->take(5)->get(),
        ]);
    }
}
