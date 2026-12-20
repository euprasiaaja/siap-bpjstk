@extends('layouts.admin')

@section('title', 'Data Pengaduan')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Data Pengaduan</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Verifikasi pengaduan masuk, tugaskan kepada pegawai, atau tolak dengan alasan jelas.</p>

    <form method="GET" class="mb-4 grid gap-2 sm:grid-cols-12">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari tiket, judul, atau nama pelapor"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-4">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-3">
            <option value="">Semua status</option>
            @foreach (\App\Models\Pengaduan::STATUS as $kode => $label)
                <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="kategori_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
            <option value="">Semua kategori</option>
            @foreach ($kategoriList as $k)
                <option value="{{ $k->id }}" @selected((string) $kategoriId === (string) $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <select name="sumber" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-1">
            <option value="">Sumber</option>
            <option value="online" @selected($sumber === 'online')>Online</option>
            <option value="langsung" @selected($sumber === 'langsung')>Langsung</option>
        </select>
        <div class="flex gap-2 sm:col-span-2">
            <button type="submit" class="flex-1 rounded-lg bg-slate-800 px-3 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
            @if ($q !== '' || $status || $kategoriId || $sumber)
                <a href="{{ route('admin.pengaduan.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tiket</th>
                    <th class="px-4 py-3">Pelapor & Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Pegawai Ditugaskan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pengaduan as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3">
                            <p class="font-mono text-xs font-semibold text-primary-900">{{ $p->nomor_tiket }}</p>
                            <span class="text-[11px] uppercase text-slate-400">{{ $p->sumber }}</span>
                        </td>
                        <td class="max-w-xs px-4 py-3">
                            <p class="truncate font-medium text-slate-800">{{ $p->judul }}</p>
                            <p class="text-xs text-slate-400">{{ $p->nama_pemohon }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $p->kategori->nama }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $p->pegawai?->user?->name ?? 'Belum ditugaskan' }}
                        </td>
                        <td class="px-4 py-3"><x-badge :warna="$p->status_warna">{{ $p->status_label }}</x-badge></td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">{{ $p->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="font-semibold text-primary-600 hover:underline">
                                {{ $p->bisaDiverifikasi() ? 'Verifikasi' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-slate-400">Tidak ada data pengaduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pengaduan->links() }}</div>
@endsection
