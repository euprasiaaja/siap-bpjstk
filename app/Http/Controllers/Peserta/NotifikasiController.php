<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('peserta.notifikasi', compact('notifikasi'));
    }

    /** Tandai satu notifikasi sebagai dibaca, lalu arahkan ke url tujuannya (jika ada). */
    public function baca(int $id)
    {
        // Selalu dibatasi ke user yang sedang login: peserta lain tidak bisa mengaksesnya (404).
        $notif = Notifikasi::where('user_id', auth()->id())->findOrFail($id);

        if (is_null($notif->dibaca_at)) {
            $notif->update(['dibaca_at' => now()]);
        }

        // Hanya izinkan url internal (path relatif) untuk mencegah open redirect.
        if ($notif->url && str_starts_with($notif->url, '/') && ! str_starts_with($notif->url, '//')) {
            return redirect($notif->url);
        }

        return redirect()->route('peserta.notifikasi.index');
    }

    public function bacaSemua()
    {
        Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_at')->update(['dibaca_at' => now()]);

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }
}