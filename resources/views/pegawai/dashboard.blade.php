@extends('layouts.pegawai')

@section('title', 'Dashboard Pegawai')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Halo, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">
                @if ($pegawai->loket && $pegawai->loket->is_active)
                    Penempatan: <strong>{{ $pegawai->loket->nama }}</strong>
                    ({{ $pegawai->loket->jenisLayanan->pluck('nama')->implode(', ') ?: 'Belum ada jenis layanan' }})
                @else
                    Anda belum ditempatkan pada loket aktif. Hubungi Admin untuk penempatan loket.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pegawai.antrean.validasi') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                <i data-lucide="qr-code" class="h-4 w-4"></i> Validasi QR
            </a>
            <a href="{{ route('pegawai.antrean.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-100">
                <i data-lucide="megaphone" class="h-4 w-4"></i> Panggil Antrean
            </a>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Pengaduan Ditugaskan Aktif" :value="$pengaduanAktif" icon="inbox" />
        <x-stat-card label="Pengaduan Diselesaikan" :value="$pengaduanSelesai" icon="check-circle-2" />
        <x-stat-card label="Antrean Menunggu (Loket)" :value="$antreanMenunggu" icon="users-round" />
        <x-stat-card label="Antrean Dilayani Hari Ini" :value="$antreanSelesaiHariIni" icon="ticket" />
    </div>

    <x-office-showcase
        class="mt-8"
        judulSection="Lokasi Tugas & Ruang Pelayanan · Cabang Medan Kota"
        :subjudulRuang="'Area pelayanan loket peserta'.($pegawai->loket ? ' (Penempatan: '.$pegawai->loket->nama.')' : '').'.'"
    />

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-primary-900">Pengaduan Tugas Aktif</h2>
                <a href="{{ route('pegawai.pengaduan.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($tugasTerbaru as $p)
                    <a href="{{ route('pegawai.pengaduan.show', $p->id) }}" class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-semibold text-primary-900">{{ $p->nomor_tiket }}</p>
                            <p class="truncate text-sm font-medium text-slate-800">{{ $p->judul }}</p>
                            <p class="text-xs text-slate-400">{{ $p->nama_pemohon }} · {{ $p->kategori->nama }}</p>
                        </div>
                        <x-badge :warna="$p->status_warna">{{ $p->status_label }}</x-badge>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada pengaduan aktif yang ditugaskan.</p>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-primary-900">Antrean Hari Ini (Sesuai Loket)</h2>
                <a href="{{ route('pegawai.antrean.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">Kelola antrean</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($antreanBerikutnya as $a)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-sm font-bold text-primary-900">{{ $a->nomor_antrean }}</span>
                                @if ($a->divalidasi_at)
                                    <span class="rounded bg-green-100 px-1.5 py-0.5 text-[10px] font-semibold text-green-800">QR OK</span>
                                @endif
                            </div>
                            <p class="truncate text-sm text-slate-700">{{ $a->nama_pemilik }} · {{ $a->jenisLayanan->nama }}</p>
                            <p class="text-xs text-slate-400">Sesi {{ substr((string) $a->jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $a->jadwal->jam_selesai, 0, 5) }} WIB</p>
                        </div>
                        <x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada antrean aktif pada loket Anda hari ini.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
