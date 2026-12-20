@extends('layouts.admin')

@section('title', 'Jenis Layanan')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Jenis Layanan Antrean</h1>
    <p class="mt-1 text-sm text-slate-500">Kelola kode awalan nomor antrean, nama layanan, dan estimasi durasi rata-rata.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <section class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">Tambah Jenis Layanan</h2>
            <form method="POST" action="{{ route('admin.layanan.store') }}" class="mt-4 space-y-4">
                @csrf
                <x-field name="kode" label="Kode Layanan (1-3 huruf)" required maxlength="3" placeholder="D" />
                <x-field name="nama" label="Nama Layanan" required maxlength="100" />
                <x-field name="durasi_menit" label="Estimasi Durasi (menit)" type="number" min="5" max="120" value="15" required />
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi (opsional)</label>
                    <textarea id="deskripsi" name="deskripsi" rows="2" maxlength="500"
                              class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('deskripsi') }}</textarea>
                </div>
                <button type="submit" class="w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Simpan Layanan
                </button>
            </form>
        </section>

        <div class="space-y-3 lg:col-span-2">
            @forelse ($layanan as $l)
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-700 text-sm font-bold text-white">
                                {{ $l->kode }}
                            </span>
                            <div>
                                <h3 class="font-bold text-slate-800">{{ $l->nama }}</h3>
                                <p class="text-xs text-slate-400">
                                    {{ $l->jadwal_count }} jadwal · {{ $l->antrean_count }} antrean
                                    · Loket: {{ $l->loket->pluck('nama')->implode(', ') ?: 'Belum dipetakan' }}
                                </p>
                            </div>
                            <x-badge :warna="$l->is_active ? 'green' : 'red'">
                                {{ $l->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-badge>
                        </div>

                        <form method="POST" action="{{ route('admin.layanan.status', $l->id) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold {{ $l->is_active ? 'text-danger' : 'text-success' }} hover:underline">
                                {{ $l->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('admin.layanan.update', $l->id) }}" class="mt-4 grid gap-2 border-t border-slate-100 pt-3 sm:grid-cols-12">
                        @csrf
                        @method('PUT')
                        <input type="text" name="kode" value="{{ $l->kode }}" required maxlength="3"
                               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm uppercase sm:col-span-2">
                        <input type="text" name="nama" value="{{ $l->nama }}" required maxlength="100"
                               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm sm:col-span-4">
                        <input type="number" name="durasi_menit" value="{{ $l->durasi_menit }}" min="5" max="120" required
                               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm sm:col-span-2" title="Durasi (menit)">
                        <input type="text" name="deskripsi" value="{{ $l->deskripsi }}" placeholder="Deskripsi" maxlength="500"
                               class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm sm:col-span-3">
                        <button type="submit" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900 sm:col-span-1">
                            Simpan
                        </button>
                    </form>
                </section>
            @empty
                <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-400">Belum ada jenis layanan.</div>
            @endforelse
        </div>
    </div>
@endsection
