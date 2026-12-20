<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\RiwayatAntrean;
use App\Models\RiwayatPengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $peserta = $user->peserta;
        abort_unless($peserta, 403, 'Profil peserta tidak ditemukan.');

        // Aktivitas terbaru: hanya milik peserta ini, digabung dari tiga sumber.
        $aktivitas = collect()
            ->merge(
                RiwayatPengaduan::with('pengaduan:id,nomor_tiket,judul')
                    ->whereHas('pengaduan', fn ($q) => $q->where('peserta_id', $peserta->id))
                    ->latest()->take(8)->get()
                    ->map(fn ($r) => [
                        'ikon' => 'message-square-warning',
                        'judul' => 'Pengaduan '.($r->pengaduan->nomor_tiket ?? ''),
                        'teks' => $r->keterangan ?: 'Status menjadi '.(\App\Models\Pengaduan::STATUS[$r->status_baru] ?? $r->status_baru),
                        'waktu' => $r->created_at,
                    ])
            )
            ->merge(
                RiwayatAntrean::with('antrean:id,nomor_antrean')
                    ->whereHas('antrean', fn ($q) => $q->where('peserta_id', $peserta->id))
                    ->latest()->take(8)->get()
                    ->map(fn ($r) => [
                        'ikon' => 'ticket',
                        'judul' => 'Antrean '.($r->antrean->nomor_antrean ?? ''),
                        'teks' => $r->keterangan ?: 'Status menjadi '.(\App\Models\Antrean::STATUS[$r->status_baru] ?? $r->status_baru),
                        'waktu' => $r->created_at,
                    ])
            )
            ->merge(
                Notifikasi::where('user_id', $user->id)->latest()->take(8)->get()
                    ->map(fn ($n) => [
                        'ikon' => 'bell',
                        'judul' => $n->judul,
                        'teks' => $n->pesan,
                        'waktu' => $n->created_at,
                    ])
            )
            ->sortByDesc('waktu')
            ->take(8)
            ->values();

        return view('peserta.dashboard', [
            'totalPengaduan' => $peserta->pengaduan()->count(),
            'diproses' => $peserta->pengaduan()->where('status', 'diproses')->count(),
            'selesai' => $peserta->pengaduan()->where('status', 'selesai')->count(),
            'antreanAktif' => $peserta->antrean()->aktif()->count(),
            'aktivitas' => $aktivitas,
        ]);
    }
}
