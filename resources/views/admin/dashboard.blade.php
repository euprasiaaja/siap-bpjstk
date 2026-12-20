@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan operasional pengaduan dan antrean pelayanan.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.pengaduan.index', ['status' => 'baru']) }}"
               class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                <i data-lucide="inbox" class="h-4 w-4"></i> Verifikasi Pengaduan ({{ $pengaduanBaru }})
            </a>
            <a href="{{ route('admin.jadwal.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-100">
                <i data-lucide="calendar-clock" class="h-4 w-4"></i> Kelola Jadwal
            </a>
        </div>
    </div>

    {{-- KARTU STATISTIK --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        <x-stat-card label="Total Peserta" :value="$totalPeserta" icon="users" />
        <x-stat-card label="Total Pengaduan" :value="$totalPengaduan" icon="message-square-warning" />
        <x-stat-card label="Pengaduan Baru" :value="$pengaduanBaru" icon="bell-ring" />
        <x-stat-card label="Sedang Diproses" :value="$pengaduanDiproses" icon="loader" />
        <x-stat-card label="Pengaduan Selesai" :value="$pengaduanSelesai" icon="check-circle-2" />
        <x-stat-card label="Antrean Hari Ini" :value="$antreanHariIni" icon="ticket" />
    </div>

    <x-office-showcase
        class="mt-8"
        judulSection="Profil Kantor & Ruang Pelayanan · Cabang Medan Kota"
        subjudulRuang="Area ruang tunggu peserta dan loket pelayanan aktif."
    />

    {{-- GRAFIK --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-primary-900">Grafik Pengaduan (7 Hari Terakhir)</h2>
            <p class="text-xs text-slate-400">Jumlah pengaduan masuk harian (online & langsung).</p>
            <div class="mt-4 h-64">
                <canvas id="chart-pengaduan"></canvas>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-primary-900">Grafik Antrean (7 Hari Terakhir)</h2>
            <p class="text-xs text-slate-400">Jumlah kunjungan antrean per hari (tidak termasuk dibatalkan).</p>
            <div class="mt-4 h-64">
                <canvas id="chart-antrean"></canvas>
            </div>
        </section>
    </div>

    {{-- DAFTAR TERBARU --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-primary-900">Pengaduan Terbaru</h2>
                <a href="{{ route('admin.pengaduan.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pengaduanTerbaru as $p)
                    <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-semibold text-primary-900">{{ $p->nomor_tiket }}</p>
                            <p class="truncate text-sm font-medium text-slate-800">{{ $p->judul }}</p>
                            <p class="text-xs text-slate-400">{{ $p->nama_pemohon }} · {{ $p->kategori->nama }}</p>
                        </div>
                        <x-badge :warna="$p->status_warna">{{ $p->status_label }}</x-badge>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada pengaduan.</p>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-primary-900">Antrean Terbaru</h2>
                <a href="{{ route('admin.antrean.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($antreanTerbaru as $a)
                    <a href="{{ route('admin.antrean.show', $a->id) }}" class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="font-mono text-sm font-bold text-primary-900">{{ $a->nomor_antrean }}</p>
                            <p class="truncate text-sm text-slate-700">{{ $a->nama_pemilik }} · {{ $a->jenisLayanan->nama }}</p>
                            <p class="text-xs text-slate-400">
                                {{ $a->tanggal_kunjungan->translatedFormat('d M Y') }} ·
                                {{ substr((string) $a->jadwal->jam_mulai, 0, 5) }} WIB
                            </p>
                        </div>
                        <x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada data antrean.</p>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Chart) return;

            const labels = @json($labelGrafik);
            const dataPengaduan = @json($dataGrafikPengaduan);
            const dataAntrean = @json($dataGrafikAntrean);

            new window.Chart(document.getElementById('chart-pengaduan'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Pengaduan',
                        data: dataPengaduan,
                        borderColor: '#1e40af',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        tension: 0.3,
                        fill: true,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                },
            });

            new window.Chart(document.getElementById('chart-antrean'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Antrean',
                        data: dataAntrean,
                        backgroundColor: '#2563eb',
                        borderRadius: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                },
            });
        });
    </script>
@endsection
