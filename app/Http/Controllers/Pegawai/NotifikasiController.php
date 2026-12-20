<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('pegawai.notifikasi', compact('notifikasi'));
    }

    public function baca(int $id)
    {
        $notif = Notifikasi::where('user_id', auth()->id())->findOrFail($id);

        if (is_null($notif->dibaca_at)) {
            $notif->update(['dibaca_at' => now()]);
        }

        if ($notif->url && str_starts_with($notif->url, '/') && ! str_starts_with($notif->url, '//')) {
            return redirect($notif->url);
        }

        return redirect()->route('pegawai.notifikasi.index');
    }

    public function bacaSemua()
    {
        Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_at')->update(['dibaca_at' => now()]);

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
