<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasUser;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $query = Peserta::with('user')
            ->withCount(['pengaduan', 'antrean'])
            ->latest('id');

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(fn ($w) => $w
                ->where('nik', 'like', "%{$q}%")
                ->orWhere('no_kpj', 'like', "%{$q}%")
                ->orWhere('no_hp', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")));
        }

        $status = $request->query('status');
        if ($status === 'aktif' || $status === 'nonaktif') {
            $query->whereHas('user', fn ($u) => $u->where('is_active', $status === 'aktif'));
        }

        return view('admin.peserta.index', [
            'peserta' => $query->paginate(12)->withQueryString(),
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function show(int $id)
    {
        $peserta = Peserta::with('user')->findOrFail($id);
        $pengaduan = $peserta->pengaduan()->with('kategori')->latest()->take(10)->get();
        $antrean = $peserta->antrean()->with(['jenisLayanan', 'jadwal'])->latest()->take(10)->get();

        return view('admin.peserta.show', compact('peserta', 'pengaduan', 'antrean'));
    }

    public function toggleStatus(int $id)
    {
        $peserta = Peserta::with('user')->findOrFail($id);
        $baru = ! $peserta->user->is_active;
        $peserta->user->update(['is_active' => $baru]);

        AktivitasUser::catat(
            'status_peserta',
            ($baru ? 'Mengaktifkan' : 'Menonaktifkan').' akun peserta '.$peserta->user->email
        );

        return back()->with('status', 'Akun peserta berhasil '.($baru ? 'diaktifkan' : 'dinonaktifkan').'.');
    }
}
