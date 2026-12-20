@extends('layouts.pegawai')

@section('title', 'Riwayat Pelayanan')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Riwayat Pelayanan Saya</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Daftar antrean dan pengaduan yang telah Anda tangani.</p>

    <form method="GET" class="mb-6 flex flex-wrap gap-2">
        <input type="date" name="tanggal" value="{{ $tanggal }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter Tanggal</button>
        @if ($tanggal)
            <a href="{{ route('pegawai.riwayat.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-primary-900">Antrean Dilayani</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($antrean as $a)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                        <div>
                            <p class="font-mono text-sm font-bold text-primary-900">{{ $a->nomor_antrean }}</p>
                            <p class="text-xs text-slate-700">{{ $a->nama_pemilik }} · {{ $a->jenisLayanan->nama }}</p>
                            <p class="text-[11px] text-slate-400">
                                {{ $a->tanggal_kunjungan->translatedFormat('d M Y') }}
                                @if ($a->loket) · {{ $a->loket->nama }} @endif
                            </p>
                        </div>
                        <x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-400">Belum ada riwayat antrean.</p>
                @endforelse
            </div>
            <div class="p-4">{{ $antrean->links() }}</div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-primary-900">Pengaduan Diselesaikan</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pengaduan as $p)
                    <a href="{{ route('pegawai.pengaduan.show', $p->id) }}" class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-semibold text-primary-900">{{ $p->nomor_tiket }}</p>
                            <p class="truncate text-sm font-medium text-slate-800">{{ $p->judul }}</p>
                            <p class="text-[11px] text-slate-400">
                                {{ $p->nama_pemohon }} · Selesai {{ $p->selesai_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>
                        <x-badge :warna="$p->status_warna">{{ $p->status_label }}</x-badge>
                    </a>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-400">Belum ada pengaduan yang diselesaikan.</p>
                @endforelse
            </div>
            <div class="p-4">{{ $pengaduan->links() }}</div>
        </section>
    </div>
@endsection
