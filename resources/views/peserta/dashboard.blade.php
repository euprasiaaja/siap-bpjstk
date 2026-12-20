@extends('layouts.peserta')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Halo, {{ auth()->user()->name }}</h1>
    <p class="mt-1 text-sm text-slate-500">Ringkasan layanan Anda.</p>

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('peserta.pengaduan.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
            <i data-lucide="plus" class="h-4 w-4"></i> Ajukan Pengaduan
        </a>
        <a href="{{ route('peserta.antrean.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-primary-500 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-700">
            <i data-lucide="ticket" class="h-4 w-4"></i> Reservasi Antrean
        </a>
        <a href="{{ route('peserta.pengaduan.lacak') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-100">
            <i data-lucide="search" class="h-4 w-4"></i> Lacak Pengaduan
        </a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Pengaduan" :value="$totalPengaduan" icon="message-square-warning" />
        <x-stat-card label="Sedang Diproses" :value="$diproses" icon="loader" />
        <x-stat-card label="Selesai" :value="$selesai" icon="check-circle-2" />
        <x-stat-card label="Antrean Aktif" :value="$antreanAktif" icon="ticket" />
    </div>

    <x-office-showcase
        class="mt-8"
        judulSection="Suasana Kantor Pelayanan · Cabang Medan Kota"
        subjudulRuang="Tunjukkan QR Code antrean Anda di area pelayanan saat jadwal kunjungan tiba."
    />

    <section class="mt-8 rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-bold text-primary-900">Aktivitas Terbaru</h2>
        </div>

        @forelse ($aktivitas as $a)
            <div class="flex gap-3 border-b border-slate-50 px-5 py-4 last:border-0">
                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-600">
                    <i data-lucide="{{ $a['ikon'] }}" class="h-4 w-4"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-800">{{ $a['judul'] }}</p>
                    <p class="text-sm text-slate-500">{{ $a['teks'] }}</p>
                    <p class="mt-0.5 text-xs text-slate-400">{{ $a['waktu']->diffForHumans() }}</p>
                </div>
            </div>
        @empty
            <div class="px-5 py-10 text-center text-sm text-slate-400">
                Belum ada aktivitas. Pengaduan dan antrean Anda akan muncul di sini.
            </div>
        @endforelse
    </section>
@endsection