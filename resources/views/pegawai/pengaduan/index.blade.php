@extends('layouts.pegawai')

@section('title', 'Pengaduan Ditugaskan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Pengaduan Ditugaskan</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar pengaduan yang diverifikasi Admin dan ditugaskan kepada Anda.</p>
        </div>
        <a href="{{ route('pegawai.pengaduan.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
            <i data-lucide="plus" class="h-4 w-4"></i> Input Pengaduan Langsung
        </a>
    </div>

    <form method="GET" class="mt-6 mb-4 flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nomor tiket, judul, atau nama pelapor"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua status</option>
            @foreach (['diproses' => 'Diproses', 'menunggu_peserta' => 'Menunggu Peserta', 'selesai' => 'Selesai'] as $kode => $label)
                <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Cari</button>
        @if ($q !== '' || $status)
            <a href="{{ route('pegawai.pengaduan.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tiket</th>
                    <th class="px-4 py-3">Pelapor & Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Ditugaskan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pengaduan as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold text-primary-900">{{ $p->nomor_tiket }}</td>
                        <td class="max-w-xs px-4 py-3">
                            <p class="truncate font-medium text-slate-800">{{ $p->judul }}</p>
                            <p class="text-xs text-slate-400">{{ $p->nama_pemohon }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $p->kategori->nama }}</td>
                        <td class="px-4 py-3"><x-badge :warna="$p->status_warna">{{ $p->status_label }}</x-badge></td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">
                            {{ $p->ditugaskan_at?->translatedFormat('d M Y, H:i') ?? $p->created_at->translatedFormat('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('pegawai.pengaduan.show', $p->id) }}" class="font-semibold text-primary-600 hover:underline">
                                {{ $p->bisaDitanganiPegawai() ? 'Tangani' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-slate-400">Belum ada pengaduan yang ditugaskan kepada Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pengaduan->links() }}</div>
@endsection
