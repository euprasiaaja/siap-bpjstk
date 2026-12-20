@extends('layouts.admin')

@section('title', 'Data Pegawai')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Data Pegawai</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola akun pegawai serta penempatannya pada loket pelayanan.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.loket.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-100">
                <i data-lucide="monitor-check" class="h-4 w-4"></i> Kelola Loket
            </a>
            <a href="{{ route('admin.pegawai.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                <i data-lucide="plus" class="h-4 w-4"></i> Tambah Pegawai
            </a>
        </div>
    </div>

    <form method="GET" class="mt-6 mb-4 flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, email, NIP, atau jabatan"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
        <select name="loket_id"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
            <option value="">Semua loket</option>
            <option value="belum" @selected($loketId === 'belum')>Belum ditempatkan</option>
            @foreach ($loketList as $l)
                <option value="{{ $l->id }}" @selected((string) $loketId === (string) $l->id)>{{ $l->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Cari</button>
        @if ($q !== '' || $loketId)
            <a href="{{ route('admin.pegawai.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Pegawai</th>
                    <th class="px-4 py-3">NIP & Jabatan</th>
                    <th class="px-4 py-3">Penempatan Loket</th>
                    <th class="px-4 py-3">Beban Tugas</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pegawai as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-800">{{ $p->user->name }}</p>
                            <p class="text-xs text-slate-400">{{ $p->user->email }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-mono text-xs text-slate-700">{{ $p->nip }}</p>
                            <p class="text-xs text-slate-400">{{ $p->jabatan ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            @if ($p->loket)
                                <p class="font-medium text-primary-900">{{ $p->loket->nama }}</p>
                                <p class="text-xs text-slate-400">
                                    Layanan: {{ $p->loket->jenisLayanan->pluck('kode')->implode(', ') ?: 'Belum ada layanan' }}
                                </p>
                            @else
                                <span class="text-xs text-yellow-700">Belum ditempatkan</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">
                            {{ $p->pengaduan_ditugaskan_count }} pengaduan · {{ $p->antrean_dilayani_count }} antrean
                        </td>
                        <td class="px-4 py-3">
                            <x-badge :warna="$p->user->is_active ? 'green' : 'red'">
                                {{ $p->user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-badge>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.pegawai.edit', $p->id) }}" class="font-semibold text-primary-600 hover:underline">Edit / Loket</a>
                            <form method="POST" action="{{ route('admin.pegawai.status', $p->id) }}" class="ml-3 inline">
                                @csrf
                                <button type="submit" class="text-xs font-medium {{ $p->user->is_active ? 'text-danger' : 'text-success' }} hover:underline">
                                    {{ $p->user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-slate-400">Belum ada data pegawai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pegawai->links() }}</div>
@endsection
