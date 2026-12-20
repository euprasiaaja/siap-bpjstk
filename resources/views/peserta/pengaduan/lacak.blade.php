@extends('layouts.peserta')

@section('title', 'Lacak Pengaduan')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Lacak Pengaduan</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Masukkan nomor tiket pengaduan Anda untuk melihat perkembangannya.</p>

    @include('peserta.pengaduan._tabs')

    <form method="GET" action="{{ route('peserta.pengaduan.lacak') }}" class="flex max-w-xl gap-2">
        <input type="text" name="nomor" value="{{ $nomor }}" placeholder="PGD-20261209-001" required maxlength="30"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm uppercase focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
        <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2 text-sm font-semibold text-white hover:bg-primary-900">Lacak</button>
    </form>
    @error('nomor') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror

    @if ($dicari && ! $hasil)
        <div class="mt-6 max-w-xl rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">
            Tiket tidak ditemukan pada akun Anda. Periksa kembali nomor tiketnya.
        </div>
    @endif

    @if ($hasil)
        <section class="mt-6 max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <p class="font-mono text-lg font-bold text-primary-900">{{ $hasil->nomor_tiket }}</p>
                <x-badge :warna="$hasil->status_warna">{{ $hasil->status_label }}</x-badge>
            </div>
            <p class="mt-2 text-sm font-medium text-slate-800">{{ $hasil->judul }}</p>
            <p class="text-xs text-slate-400">{{ $hasil->kategori->nama }}</p>

            <div class="mt-5">
                @include('peserta.pengaduan._timeline', ['riwayat' => $hasil->riwayat])
            </div>

            <a href="{{ route('peserta.pengaduan.show', $hasil->id) }}"
               class="mt-5 inline-block text-sm font-semibold text-primary-600 hover:underline">Lihat detail lengkap</a>
        </section>
    @endif
@endsection