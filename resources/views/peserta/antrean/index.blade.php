@extends('layouts.peserta')

@section('title', $mode === 'riwayat' ? 'Riwayat Antrean' : 'Daftar Antrean')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">{{ $mode === 'riwayat' ? 'Riwayat Antrean' : 'Antrean Online' }}</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">
        {{ $mode === 'riwayat' ? 'Daftar antrean yang telah selesai, dilewati, atau dibatalkan.' : 'Kelola reservasi antrean dan tiket QR Code kunjungan Anda.' }}
    </p>

    @include('peserta.antrean._tabs')

    @if ($antreanAktif)
        <section class="mb-6 rounded-xl border border-primary-100 bg-primary-50/70 p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wide text-primary-700">Antrean Aktif</span>
                        <x-badge :warna="$antreanAktif->status_warna">{{ $antreanAktif->status_label }}</x-badge>
                    </div>
                    <div class="mt-2 flex flex-wrap items-baseline gap-3">
                        <span class="font-mono text-3xl font-extrabold text-primary-900">{{ $antreanAktif->nomor_antrean }}</span>
                        <span class="text-sm font-medium text-slate-700">{{ $antreanAktif->jenisLayanan->nama }}</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-600">
                        {{ $antreanAktif->tanggal_kunjungan->translatedFormat('l, d F Y') }}
                        · Sesi {{ substr((string) $antreanAktif->jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $antreanAktif->jadwal->jam_selesai, 0, 5) }} WIB
                        @if ($antreanAktif->estimasi_waktu)
                            · Perkiraan ~{{ substr((string) $antreanAktif->estimasi_waktu, 0, 5) }} WIB (bukan jaminan)
                        @endif
                    </p>
                </div>

                <a href="{{ route('peserta.antrean.show', $antreanAktif->id) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    <i data-lucide="qr-code" class="h-4 w-4"></i> Lihat Tiket & QR Code
                </a>
            </div>
        </section>
    @endif

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nomor antrean atau layanan"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
        <select name="status"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
            <option value="">Semua status</option>
            @foreach (\App\Models\Antrean::STATUS as $kode => $label)
                @if ($mode !== 'riwayat' || in_array($kode, ['selesai', 'dilewati', 'dibatalkan']))
                    <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
                @endif
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Cari</button>
        @if ($q !== '' || $status)
            <a href="{{ url()->current() }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-100">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nomor</th>
                    <th class="px-4 py-3">Jenis Layanan</th>
                    <th class="px-4 py-3">Tanggal & Sesi</th>
                    <th class="px-4 py-3">Perkiraan Waktu</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($antrean as $a)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-sm font-bold text-primary-900">{{ $a->nomor_antrean }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $a->jenisLayanan->nama }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                            {{ $a->tanggal_kunjungan->translatedFormat('d M Y') }}
                            <span class="block text-xs text-slate-400">
                                {{ substr((string) $a->jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $a->jadwal->jam_selesai, 0, 5) }} WIB
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                            @if ($a->estimasi_waktu)
                                ~{{ substr((string) $a->estimasi_waktu, 0, 5) }} WIB
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3"><x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('peserta.antrean.show', $a->id) }}" class="font-semibold text-primary-600 hover:underline">Tiket QR</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-slate-400">
                            Belum ada data antrean{{ ($q !== '' || $status) ? ' yang sesuai pencarian' : '' }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $antrean->links() }}</div>
@endsection
