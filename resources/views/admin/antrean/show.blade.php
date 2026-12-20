@extends('layouts.admin')

@section('title', 'Detail Antrean '.$antrean->nomor_antrean)

@section('content')
    <a href="{{ route('admin.antrean.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Data Antrean
    </a>

    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-mono text-2xl font-bold text-primary-900">{{ $antrean->nomor_antrean }}</h1>
        <x-badge :warna="$antrean->status_warna">{{ $antrean->status_label }}</x-badge>
        <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-medium uppercase text-slate-700">{{ $antrean->sumber }}</span>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-primary-900">Informasi Antrean</h2>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-400">Nama Peserta / Pengunjung</dt><dd class="font-semibold">{{ $antrean->nama_pemilik }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Kode QR</dt><dd class="font-mono text-xs">{{ $antrean->kode_qr }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Jenis Layanan</dt><dd>{{ $antrean->jenisLayanan->kode }} · {{ $antrean->jenisLayanan->nama }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Tanggal & Sesi</dt><dd>{{ $antrean->tanggal_kunjungan->translatedFormat('d F Y') }} ({{ substr((string) $antrean->jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $antrean->jadwal->jam_selesai, 0, 5) }} WIB)</dd></div>
                    <div><dt class="text-xs text-slate-400">Perkiraan Waktu</dt><dd>{{ $antrean->estimasi_waktu ? '~'.substr((string) $antrean->estimasi_waktu, 0, 5).' WIB' : '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Loket / Petugas</dt><dd>{{ $antrean->loket?->nama ?? '-' }} {{ $antrean->pegawai?->user ? '· '.$antrean->pegawai->user->name : '' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">QR Divalidasi</dt><dd>{{ $antrean->divalidasi_at?->translatedFormat('d M Y, H:i') ?? 'Belum divalidasi' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Selesai Dilayani</dt><dd>{{ $antrean->selesai_at?->translatedFormat('d M Y, H:i') ?? '-' }}</dd></div>
                    @if ($antrean->catatan)
                        <div class="sm:col-span-2"><dt class="text-xs text-slate-400">Catatan</dt><dd>{{ $antrean->catatan }}</dd></div>
                    @endif
                </dl>
            </section>

            @if ($antrean->status === 'menunggu')
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-primary-900">Pembatalan Antrean (Admin)</h2>
                    <form method="POST" action="{{ route('admin.antrean.batal', $antrean->id) }}"
                          onsubmit="return confirm('Batalkan antrean {{ $antrean->nomor_antrean }}?')"
                          class="mt-3 flex flex-wrap gap-2">
                        @csrf
                        <input type="text" name="alasan" maxlength="200" placeholder="Alasan pembatalan (opsional)"
                               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <button type="submit" class="rounded-lg bg-danger px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                            Batalkan Antrean
                        </button>
                    </form>
                </section>
            @endif
        </div>

        <aside class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-bold text-primary-900">Riwayat Antrean</h2>
            <ol class="relative space-y-4 border-l-2 border-slate-200 pl-5">
                @foreach ($antrean->riwayat as $r)
                    <li class="relative">
                        <span class="absolute -left-[25px] top-1 h-2.5 w-2.5 rounded-full {{ $loop->last ? 'bg-primary-700' : 'bg-slate-300' }}"></span>
                        <p class="text-xs font-bold text-slate-800">{{ \App\Models\Antrean::STATUS[$r->status_baru] ?? $r->status_baru }}</p>
                        @if ($r->keterangan)
                            <p class="text-xs text-slate-500">{{ $r->keterangan }}</p>
                        @endif
                        <p class="text-[11px] text-slate-400">
                            {{ $r->created_at->translatedFormat('d M Y, H:i') }}
                            @if ($r->user) · {{ $r->user->name }} @endif
                        </p>
                    </li>
                @endforeach
            </ol>
        </aside>
    </div>
@endsection
