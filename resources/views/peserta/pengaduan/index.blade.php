@extends('layouts.peserta')

@section('title', $mode === 'riwayat' ? 'Riwayat Pengaduan' : 'Daftar Pengaduan')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">{{ $mode === 'riwayat' ? 'Riwayat Pengaduan' : 'Daftar Pengaduan' }}</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">
        {{ $mode === 'riwayat' ? 'Pengaduan yang sudah selesai atau ditolak.' : 'Seluruh pengaduan yang pernah Anda ajukan.' }}
    </p>

    @include('peserta.pengaduan._tabs')

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nomor tiket atau judul"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
        <select name="status"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
            <option value="">Semua status</option>
            @foreach (\App\Models\Pengaduan::STATUS as $kode => $label)
                @if ($mode !== 'riwayat' || in_array($kode, ['selesai', 'ditolak']))
                    <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
                @endif
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Cari</button>
        @if ($q !== '' || $status)
            <a href="{{ url()->current() }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tiket</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pengaduan as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold text-primary-900">{{ $p->nomor_tiket }}</td>
                        <td class="max-w-xs truncate px-4 py-3">{{ $p->judul }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $p->kategori->nama }}</td>
                        <td class="px-4 py-3"><x-badge :warna="$p->status_warna">{{ $p->status_label }}</x-badge></td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-500">{{ $p->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('peserta.pengaduan.show', $p->id) }}" class="font-semibold text-primary-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-slate-400">
                            Belum ada pengaduan{{ ($q !== '' || $status) ? ' yang sesuai pencarian' : '' }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pengaduan->links() }}</div>
@endsection