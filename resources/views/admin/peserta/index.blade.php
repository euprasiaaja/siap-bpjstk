@extends('layouts.admin')

@section('title', 'Data Peserta')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Data Peserta</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Daftar akun peserta terdaftar beserta status keaktifan.</p>

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, email, NIK, nomor KPJ, atau HP"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
        <select name="status"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
            <option value="">Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Cari</button>
        @if ($q !== '' || $status)
            <a href="{{ route('admin.peserta.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Peserta</th>
                    <th class="px-4 py-3">NIK / KPJ</th>
                    <th class="px-4 py-3">No. HP</th>
                    <th class="px-4 py-3">Aktivitas</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($peserta as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-800">{{ $p->user->name }}</p>
                            <p class="text-xs text-slate-400">{{ $p->user->email }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-600">
                            {{ $p->nik }}
                            @if ($p->no_kpj)
                                <span class="block text-slate-400">KPJ: {{ $p->no_kpj }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $p->no_hp }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">
                            {{ $p->pengaduan_count }} pengaduan · {{ $p->antrean_count }} antrean
                        </td>
                        <td class="px-4 py-3">
                            <x-badge :warna="$p->user->is_active ? 'green' : 'red'">
                                {{ $p->user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-badge>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.peserta.show', $p->id) }}" class="font-semibold text-primary-600 hover:underline">Detail</a>
                            <form method="POST" action="{{ route('admin.peserta.status', $p->id) }}" class="ml-3 inline">
                                @csrf
                                <button type="submit" class="text-xs font-medium {{ $p->user->is_active ? 'text-danger' : 'text-success' }} hover:underline">
                                    {{ $p->user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-slate-400">Belum ada data peserta.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $peserta->links() }}</div>
@endsection
