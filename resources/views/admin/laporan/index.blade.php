@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
    @php
        $queryFilter = array_filter([
            'dari' => $dari,
            'sampai' => $sampai,
            'status_pengaduan' => $status_pengaduan,
            'kategori_id' => $kategori_id,
            'status_antrean' => $status_antrean,
            'jenis_layanan_id' => $jenis_layanan_id,
        ], fn ($v) => ! is_null($v) && $v !== '');
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Laporan Pengaduan & Antrean</h1>
            <p class="mt-1 text-sm text-slate-500">Filter periode dan ekspor rekapitulasi ke format PDF atau Excel (.xlsx).</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.laporan.pdf', $queryFilter) }}"
               class="inline-flex items-center gap-1.5 rounded-lg bg-danger px-3.5 py-2 text-xs font-semibold text-white hover:bg-red-700">
                <i data-lucide="file-text" class="h-4 w-4"></i> Ekspor PDF
            </a>
            <a href="{{ route('admin.laporan.excel', $queryFilter) }}"
               class="inline-flex items-center gap-1.5 rounded-lg bg-success px-3.5 py-2 text-xs font-semibold text-white hover:bg-green-700">
                <i data-lucide="file-spreadsheet" class="h-4 w-4"></i> Excel Gabungan
            </a>
            <a href="{{ route('admin.laporan.excel.pengaduan', $queryFilter) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100">
                Excel Pengaduan
            </a>
            <a href="{{ route('admin.laporan.excel.antrean', $queryFilter) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100">
                Excel Antrean
            </a>
        </div>
    </div>

    <form method="GET" class="mt-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-12">
        <div class="sm:col-span-2">
            <label class="block text-xs font-medium text-slate-600">Dari Tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-medium text-slate-600">Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-medium text-slate-600">Status Pengaduan</label>
            <select name="status_pengaduan" class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                <option value="">Semua</option>
                @foreach (\App\Models\Pengaduan::STATUS as $kode => $label)
                    <option value="{{ $kode }}" @selected($status_pengaduan === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-medium text-slate-600">Kategori Pengaduan</label>
            <select name="kategori_id" class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                <option value="">Semua</option>
                @foreach ($kategoriList as $k)
                    <option value="{{ $k->id }}" @selected((int) $kategori_id === (int) $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-medium text-slate-600">Status Antrean</label>
            <select name="status_antrean" class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                <option value="">Semua</option>
                @foreach (\App\Models\Antrean::STATUS as $kode => $label)
                    <option value="{{ $kode }}" @selected($status_antrean === $kode)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-medium text-slate-600">Jenis Layanan</label>
            <select name="jenis_layanan_id" class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs">
                <option value="">Semua</option>
                @foreach ($layananList as $l)
                    <option value="{{ $l->id }}" @selected((int) $jenis_layanan_id === (int) $l->id)>{{ $l->kode }} · {{ $l->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2 sm:col-span-12">
            <button type="submit" class="rounded-lg bg-primary-700 px-4 py-2 text-xs font-semibold text-white hover:bg-primary-900">Terapkan Filter</button>
            <a href="{{ route('admin.laporan.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs hover:bg-slate-100">Reset</a>
        </div>
    </form>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
        <x-stat-card label="Total Pengaduan" :value="$ringkasan['total_pengaduan']" icon="message-square-warning" />
        <x-stat-card label="Pengaduan Selesai" :value="$ringkasan['pengaduan_selesai']" icon="check-circle-2" />
        <x-stat-card label="Pengaduan Ditolak" :value="$ringkasan['pengaduan_ditolak']" icon="x-circle" />
        <x-stat-card label="Total Antrean" :value="$ringkasan['total_antrean']" icon="ticket" />
        <x-stat-card label="Antrean Selesai" :value="$ringkasan['antrean_selesai']" icon="check-check" />
        <x-stat-card label="Rata-rata Penilaian" :value="$ringkasan['rata_rating']" icon="star" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-primary-900">Pratinjau Pengaduan (Maks. 25)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs">
                    <thead class="bg-slate-50 uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5">Tiket</th>
                            <th class="px-4 py-2.5">Pelapor</th>
                            <th class="px-4 py-2.5">Kategori</th>
                            <th class="px-4 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pengaduan as $p)
                            <tr>
                                <td class="px-4 py-2.5 font-mono font-semibold text-primary-900">{{ $p->nomor_tiket }}</td>
                                <td class="px-4 py-2.5">{{ $p->nama_pemohon }}</td>
                                <td class="px-4 py-2.5 text-slate-500">{{ $p->kategori->nama }}</td>
                                <td class="px-4 py-2.5"><x-badge :warna="$p->status_warna">{{ $p->status_label }}</x-badge></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Tidak ada data pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-primary-900">Pratinjau Antrean (Maks. 25)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs">
                    <thead class="bg-slate-50 uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5">Nomor</th>
                            <th class="px-4 py-2.5">Peserta</th>
                            <th class="px-4 py-2.5">Layanan</th>
                            <th class="px-4 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($antrean as $a)
                            <tr>
                                <td class="px-4 py-2.5 font-mono font-bold text-primary-900">{{ $a->nomor_antrean }}</td>
                                <td class="px-4 py-2.5">{{ $a->nama_pemilik }}</td>
                                <td class="px-4 py-2.5 text-slate-500">{{ $a->jenisLayanan->nama }}</td>
                                <td class="px-4 py-2.5"><x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Tidak ada data pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
