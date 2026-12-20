@extends('layouts.admin')

@section('title', 'Detail Peserta · '.$peserta->user->name)

@section('content')
    <a href="{{ route('admin.peserta.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Data Peserta
    </a>

    <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-primary-900">{{ $peserta->user->name }}</h1>
            <x-badge :warna="$peserta->user->is_active ? 'green' : 'red'">
                {{ $peserta->user->is_active ? 'Aktif' : 'Nonaktif' }}
            </x-badge>
        </div>

        <form method="POST" action="{{ route('admin.peserta.status', $peserta->id) }}">
            @csrf
            <button type="submit"
                    class="rounded-lg border px-4 py-2 text-sm font-semibold {{ $peserta->user->is_active ? 'border-red-300 text-danger hover:bg-red-50' : 'border-green-300 text-success hover:bg-green-50' }}">
                {{ $peserta->user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
            </button>
        </form>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <section class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">Informasi Peserta</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div><dt class="text-xs text-slate-400">Email</dt><dd class="font-medium">{{ $peserta->user->email }}</dd></div>
                <div><dt class="text-xs text-slate-400">NIK</dt><dd class="font-mono font-medium">{{ $peserta->nik }}</dd></div>
                <div><dt class="text-xs text-slate-400">Nomor KPJ</dt><dd class="font-mono">{{ $peserta->no_kpj ?? '-' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Nomor HP</dt><dd>{{ $peserta->no_hp }}</dd></div>
                <div><dt class="text-xs text-slate-400">Tanggal Lahir</dt><dd>{{ $peserta->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Jenis Kelamin</dt><dd>{{ $peserta->jenis_kelamin === 'L' ? 'Laki-laki' : ($peserta->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</dd></div>
                <div><dt class="text-xs text-slate-400">Alamat</dt><dd>{{ $peserta->alamat ?? '-' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Login Terakhir</dt><dd>{{ $peserta->user->last_login_at?->translatedFormat('d M Y, H:i') ?? 'Belum pernah' }}</dd></div>
            </dl>
        </section>

        <div class="space-y-6 lg:col-span-2">
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-bold text-primary-900">Riwayat Pengaduan Terbaru</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($pengaduan as $pg)
                        <a href="{{ route('admin.pengaduan.show', $pg->id) }}" class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50">
                            <div class="min-w-0">
                                <p class="font-mono text-xs font-semibold text-primary-900">{{ $pg->nomor_tiket }}</p>
                                <p class="truncate text-sm text-slate-800">{{ $pg->judul }}</p>
                                <p class="text-xs text-slate-400">{{ $pg->kategori->nama }} · {{ $pg->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                            <x-badge :warna="$pg->status_warna">{{ $pg->status_label }}</x-badge>
                        </a>
                    @empty
                        <p class="px-5 py-6 text-center text-sm text-slate-400">Belum pernah mengajukan pengaduan.</p>
                    @endforelse
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-bold text-primary-900">Riwayat Antrean Terbaru</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($antrean as $a)
                        <a href="{{ route('admin.antrean.show', $a->id) }}" class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50">
                            <div>
                                <p class="font-mono text-sm font-bold text-primary-900">{{ $a->nomor_antrean }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $a->jenisLayanan->nama }} · {{ $a->tanggal_kunjungan->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge>
                        </a>
                    @empty
                        <p class="px-5 py-6 text-center text-sm text-slate-400">Belum pernah mengambil antrean.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
