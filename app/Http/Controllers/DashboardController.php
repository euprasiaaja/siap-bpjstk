<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return match ($request->user()->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_PEGAWAI => redirect()->route('pegawai.dashboard'),
            User::ROLE_PESERTA => redirect()->route('peserta.dashboard'),
            default => abort(403, 'Role pengguna tidak dikenali.'),
        };
    }
}
