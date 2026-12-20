@extends('layouts.admin')

@section('title', 'Kategori Pengaduan')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Kategori Pengaduan</h1>
    <p class="mt-1 text-sm text-slate-500">Kelola kategori pengaduan yang tersedia bagi peserta.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <section class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">Tambah Kategori</h2>
            <form method="POST" action="{{ route('admin.kategori.store') }}" class="mt-4 space-y-4">
                @csrf
                <x-field name="nama" label="Nama Kategori" required maxlength="100" />
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi (opsional)</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="500"
                              class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('deskripsi') }}</textarea>
                </div>
                <button type="submit" class="w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Simpan Kategori
                </button>
            </form>
        </section>

        <div class="space-y-3 lg:col-span-2">
            @forelse ($kategori as $k)
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-800">{{ $k->nama }}</h3>
                            <x-badge :warna="$k->is_active ? 'green' : 'red'">
                                {{ $k->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-badge>
                            <span class="text-xs text-slate-400">({{ $k->pengaduan_count }} pengaduan)</span>
                        </div>
                        <form method="POST" action="{{ route('admin.kategori.status', $k->id) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold {{ $k->is_active ? 'text-danger' : 'text-success' }} hover:underline">
                                {{ $k->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('admin.kategori.update', $k->id) }}" class="mt-3 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nama" value="{{ $k->nama }}" required maxlength="100"
                               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        <input type="text" name="deskripsi" value="{{ $k->deskripsi }}" placeholder="Deskripsi" maxlength="500"
                               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        <button type="submit" class="rounded-lg bg-slate-800 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-slate-900">
                            Perbarui
                        </button>
                    </form>
                </section>
            @empty
                <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-400">Belum ada kategori.</div>
            @endforelse
        </div>
    </div>
@endsection
