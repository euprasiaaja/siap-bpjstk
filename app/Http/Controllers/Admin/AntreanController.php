<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\JenisLayanan;
use App\Services\AntreanService;
use Illuminate\Http\Request;

class AntreanController extends Controller
{
    public function index(Request $request)
    {
        $query = Antrean::with(['jenisLayanan', 'jadwal', 'peserta.user', 'loket', 'pegawai.user'])
            ->orderByDesc('tanggal_kunjungan')
            ->latest('id');

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(fn ($w) => $w
                ->where('nomor_antrean', 'like', "%{$q}%")
                ->orWhere('nama_pengunjung', 'like', "%{$q}%")
                ->orWhereHas('peserta.user', fn ($u) => $u->where('name', 'like', "%{$q}%")));
        }

        $tanggal = $request->query('tanggal');
        if ($tanggal) {
            $query->whereDate('tanggal_kunjungan', $tanggal);
        }

        $layananId = $request->query('jenis_layanan_id');
        if ($layananId) {
            $query->where('jenis_layanan_id', (int) $layananId);
        }

        $status = $request->query('status');
        if ($status && array_key_exists($status, Antrean::STATUS)) {
            $query->where('status', $status);
        }

        $sumber = $request->query('sumber');
        if ($sumber && in_array($sumber, ['online', 'langsung'], true)) {
            $query->where('sumber', $sumber);
        }

        return view('admin.antrean.index', [
            'antrean' => $query->paginate(15)->withQueryString(),
            'layananList' => JenisLayanan::orderBy('kode')->get(),
            'q' => $q,
            'tanggal' => $tanggal,
            'layananId' => $layananId,
            'status' => $status,
            'sumber' => $sumber,
        ]);
    }

    public function show(int $id)
    {
        $antrean = Antrean::with([
            'jenisLayanan',
            'jadwal',
            'peserta.user',
            'loket',
            'pegawai.user',
            'pembuat',
            'riwayat.user',
            'penilaian',
        ])->findOrFail($id);

        return view('admin.antrean.show', compact('antrean'));
    }

    public function batal(Request $request, int $id, AntreanService $service)
    {
        $antrean = Antrean::findOrFail($id);
        $data = $request->validate(['alasan' => ['nullable', 'string', 'max:200']]);

        $service->batalkan($antrean, $request->user(), $data['alasan'] ?? null);

        return back()->with('status', 'Antrean '.$antrean->nomor_antrean.' berhasil dibatalkan.');
    }
}
