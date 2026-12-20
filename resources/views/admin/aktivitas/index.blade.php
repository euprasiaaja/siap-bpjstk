@extends('layouts.admin')

@section('title', 'Aktivitas Pengguna')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Aktivitas Pengguna</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Catatan audit aktivitas login, pengaduan, antrean, dan perubahan data sistem.</p>

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari aksi, deskripsi, atau nama user"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua role</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="pegawai" @selected($role === 'pegawai')>Pegawai</option>
            <option value="peserta" @selected($role === 'peserta')>Peserta</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
        @if ($q !== '' || $role)
            <a href="{{ route('admin.aktivitas.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($aktivitas as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">{{ $log->created_at->translatedFormat('d M Y, H:i:s') }}</td>
                        <td class="px-4 py-3">
                            @if ($log->user)
                                <p class="font-medium text-slate-800">{{ $log->user->name }}</p>
                                <p class="text-[11px] capitalize text-slate-400">{{ $log->user->role }}</p>
                            @else
                                <span class="text-xs text-slate-400">Tamu / Sistem</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold text-primary-900">{{ $log->aksi }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $log->deskripsi }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-400">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-slate-400">Belum ada catatan aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $aktivitas->links() }}</div>
@endsection
