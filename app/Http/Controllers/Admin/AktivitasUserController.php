<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasUser;
use Illuminate\Http\Request;

class AktivitasUserController extends Controller
{
    public function index(Request $request)
    {
        $query = AktivitasUser::with('user')->latest('id');

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(fn ($w) => $w
                ->where('aksi', 'like', "%{$q}%")
                ->orWhere('deskripsi', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")));
        }

        $role = $request->query('role');
        if ($role && in_array($role, ['admin', 'pegawai', 'peserta'], true)) {
            $query->whereHas('user', fn ($u) => $u->where('role', $role));
        }

        return view('admin.aktivitas.index', [
            'aktivitas' => $query->paginate(20)->withQueryString(),
            'q' => $q,
            'role' => $role,
        ]);
    }
}
