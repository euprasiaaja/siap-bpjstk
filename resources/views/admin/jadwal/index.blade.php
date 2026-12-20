@extends('layouts.admin')

@section('title', 'Jadwal dan Kuota')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Jadwal dan Kuota Layanan</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola jadwal harian, sesi, dan kapasitas kuota (online dan langsung memakai kuota yang sama).</p>
        </div>

        <a href="{{ route('admin.jadwal.konfigurasi') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
            <i data-lucide="calendar-cog" class="h-4 w-4"></i> Hari Operasional, Jumat & Generate Massal
        </a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- TAMBAH JADWAL SATUAN --}}
        <section class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">Tambah Jadwal Satuan</h2>
            <form method="POST" action="{{ route('admin.jadwal.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Jenis Layanan <span class="text-danger">*</span></label>
                    <select name="jenis_layanan_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($layananList as $l)
                            <option value="{{ $l->id }}" @selected((string) old('jenis_layanan_id') === (string) $l->id)>
                                {{ $l->kode }} · {{ $l->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <x-field name="tanggal" label="Tanggal" type="date" :value="today()->toDateString()" :min="today()->toDateString()" required />
                <x-field name="nama_sesi" label="Nama Sesi (opsional)" placeholder="Sesi Pagi" maxlength="50" />

                <div class="grid grid-cols-2 gap-3">
                    <x-field name="jam_mulai" label="Jam Mulai" type="time" required />
                    <x-field name="jam_selesai" label="Jam Selesai" type="time" required />
                </div>

                <x-field name="kuota" label="Kuota" type="number" min="1" max="500" value="10" required />

                <button type="submit" class="w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Tambah Jadwal
                </button>
            </form>
        </section>

        {{-- DAFTAR JADWAL --}}
        <div class="space-y-4 lg:col-span-2">
            <form method="GET" class="flex flex-wrap gap-2">
                <select name="jenis_layanan_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua layanan</option>
                    @foreach ($layananList as $l)
                        <option value="{{ $l->id }}" @selected((string) $layananId === (string) $l->id)>{{ $l->kode }} · {{ $l->nama }}</option>
                    @endforeach
                </select>
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua status</option>
                    <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                </select>
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
                @if ($layananId || $tanggal || $status)
                    <a href="{{ route('admin.jadwal.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-100">Reset</a>
                @endif
            </form>

            <div class="space-y-3">
                @forelse ($jadwal as $j)
                    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded bg-primary-700 px-2 py-0.5 text-xs font-bold text-white">{{ $j->jenisLayanan->kode }}</span>
                                    <span class="font-semibold text-slate-800">{{ $j->tanggal->translatedFormat('l, d M Y') }}</span>
                                    @if ($j->tanggal->isFriday())
                                        <span class="rounded bg-blue-100 px-2 py-0.5 text-[11px] font-semibold text-blue-800">Jumat</span>
                                    @endif
                                    <x-badge :warna="$j->is_active ? 'green' : 'red'">
                                        {{ $j->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $j->jenisLayanan->nama }}
                                    · Terpakai: <strong>{{ $j->terpakai_count }} / {{ $j->kuota }}</strong>
                                </p>
                            </div>

                            <form method="POST" action="{{ route('admin.jadwal.status', $j->id) }}">
                                @csrf
                                <button type="submit" class="text-xs font-semibold {{ $j->is_active ? 'text-danger' : 'text-success' }} hover:underline">
                                    {{ $j->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>

                        <form method="POST" action="{{ route('admin.jadwal.update', $j->id) }}" class="mt-3 grid gap-2 border-t border-slate-100 pt-3 sm:grid-cols-12">
                            @csrf
                            @method('PUT')
                            <input type="text" name="nama_sesi" value="{{ $j->nama_sesi }}" placeholder="Nama sesi" maxlength="50"
                                   class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs sm:col-span-4">
                            <input type="time" name="jam_mulai" value="{{ substr((string) $j->jam_mulai, 0, 5) }}" required
                                   class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs sm:col-span-2">
                            <input type="time" name="jam_selesai" value="{{ substr((string) $j->jam_selesai, 0, 5) }}" required
                                   class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs sm:col-span-2">
                            <input type="number" name="kuota" value="{{ $j->kuota }}" min="{{ max(1, $j->terpakai_count) }}" max="500" required
                                   class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs sm:col-span-2" title="Kuota">
                            <button type="submit" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900 sm:col-span-2">
                                Simpan
                            </button>
                        </form>
                    </section>
                @empty
                    <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-400">
                        Belum ada jadwal layanan untuk filter ini.
                    </div>
                @endforelse
            </div>

            <div>{{ $jadwal->links() }}</div>
        </div>
    </div>
@endsection
