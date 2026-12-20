@extends('layouts.admin')

@section('title', 'Loket Pelayanan')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Loket Pelayanan</h1>
    <p class="mt-1 text-sm text-slate-500">Atur loket serta jenis layanan yang menjadi tanggung jawab masing-masing loket.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- FORM TAMBAH LOKET --}}
        <section class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">Tambah Loket</h2>
            <form method="POST" action="{{ route('admin.loket.store') }}" class="mt-4 space-y-4">
                @csrf
                <x-field name="nama" label="Nama Loket" required placeholder="Loket 3" />
                <div>
                    <label for="keterangan" class="block text-sm font-medium text-slate-700">Keterangan</label>
                    <input id="keterangan" name="keterangan" type="text" value="{{ old('keterangan') }}" maxlength="255"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none">
                </div>
                <div>
                    <p class="block text-sm font-medium text-slate-700">Jenis Layanan yang Dilayani</p>
                    <div class="mt-2 space-y-2">
                        @foreach ($layananList as $jl)
                            <label class="flex items-center gap-2 text-sm text-slate-700">
                                <input type="checkbox" name="jenis_layanan[]" value="{{ $jl->id }}"
                                       @checked(in_array($jl->id, (array) old('jenis_layanan', [])))
                                       class="rounded border-slate-300">
                                <span><strong>{{ $jl->kode }}</strong> · {{ $jl->nama }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Tambah Loket
                </button>
            </form>
        </section>

        {{-- DAFTAR LOKET --}}
        <div class="space-y-4 lg:col-span-2">
            @forelse ($loketList as $l)
                <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-bold text-primary-900">{{ $l->nama }}</h3>
                            <x-badge :warna="$l->is_active ? 'green' : 'red'">
                                {{ $l->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-badge>
                        </div>

                        <form method="POST" action="{{ route('admin.loket.status', $l->id) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold {{ $l->is_active ? 'text-danger' : 'text-success' }} hover:underline">
                                {{ $l->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>

                    @if ($l->keterangan)
                        <p class="mt-1 text-xs text-slate-500">{{ $l->keterangan }}</p>
                    @endif

                    <p class="mt-3 text-xs text-slate-500">
                        Pegawai ditempatkan:
                        <strong class="text-slate-700">{{ $l->pegawai->map(fn ($pg) => $pg->user->name)->implode(', ') ?: 'Belum ada' }}</strong>
                    </p>

                    <form method="POST" action="{{ route('admin.loket.update', $l->id) }}" class="mt-4 space-y-3 border-t border-slate-100 pt-4">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium text-slate-600">Nama Loket</label>
                                <input type="text" name="nama" value="{{ $l->nama }}" required maxlength="50"
                                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600">Keterangan</label>
                                <input type="text" name="keterangan" value="{{ $l->keterangan }}" maxlength="255"
                                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-600">Tanggung Jawab Jenis Layanan:</p>
                            <div class="mt-1.5 flex flex-wrap gap-3">
                                @php $terpilih = $l->jenisLayanan->pluck('id')->all(); @endphp
                                @foreach ($layananList as $jl)
                                    <label class="inline-flex items-center gap-1.5 text-xs text-slate-700">
                                        <input type="checkbox" name="jenis_layanan[]" value="{{ $jl->id }}"
                                               @checked(in_array($jl->id, $terpilih))
                                               class="rounded border-slate-300">
                                        <span><strong>{{ $jl->kode }}</strong> · {{ $jl->nama }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-1.5 text-xs font-semibold text-white hover:bg-slate-900">
                            Simpan Pengaturan Loket
                        </button>
                    </form>
                </section>
            @empty
                <div class="rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-400">
                    Belum ada loket terdaftar.
                </div>
            @endforelse
        </div>
    </div>
@endsection
