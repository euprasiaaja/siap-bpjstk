@extends('layouts.peserta')

@section('title', 'Tiket Antrean '.$antrean->nomor_antrean)

@section('content')
    <a href="{{ route('peserta.antrean.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800 print:hidden">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Daftar antrean
    </a>

    <div class="mt-2 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="font-mono text-2xl font-bold text-primary-900">Tiket {{ $antrean->nomor_antrean }}</h1>
            <x-badge :warna="$antrean->status_warna">{{ $antrean->status_label }}</x-badge>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('peserta.antrean.qr', $antrean->id) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium hover:bg-slate-100">
                <i data-lucide="download" class="h-4 w-4"></i> Unduh QR
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-primary-700 px-3.5 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                <i data-lucide="printer" class="h-4 w-4"></i> Cetak Tiket
            </button>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">

            {{-- KARTU TIKET + QR CODE --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-primary-900 px-6 py-4 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-blue-200">SIAP BPJSTK · Tiket Antrean</p>
                            <p class="mt-0.5 text-sm font-semibold">{{ $antrean->jenisLayanan->nama }}</p>
                        </div>
                        <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                            {{ $antrean->sumber === 'online' ? 'Reservasi Online' : 'Datang Langsung' }}
                        </span>
                    </div>
                </div>

                <div class="grid items-center gap-6 p-6 sm:grid-cols-5">
                    <div class="sm:col-span-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Nomor Antrean</p>
                        <p class="mt-1 font-mono text-5xl font-extrabold tracking-tight text-primary-900">
                            {{ $antrean->nomor_antrean }}
                        </p>

                        <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs text-slate-400">Tanggal Kunjungan</dt>
                                <dd class="font-semibold text-slate-800">{{ $antrean->tanggal_kunjungan->translatedFormat('l, d F Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Jam Sesi Pelayanan</dt>
                                <dd class="font-semibold text-slate-800">
                                    @if ($antrean->jadwal->nama_sesi)
                                        {{ $antrean->jadwal->nama_sesi }} ·
                                    @endif
                                    {{ substr((string) $antrean->jadwal->jam_mulai, 0, 5) }} – {{ substr((string) $antrean->jadwal->jam_selesai, 0, 5) }} WIB
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Perkiraan Waktu Dilayani</dt>
                                <dd class="font-semibold text-primary-700">
                                    {{ $antrean->estimasi_waktu ? '~'.substr((string) $antrean->estimasi_waktu, 0, 5).' WIB' : '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-400">Status Saat Ini</dt>
                                <dd class="mt-0.5"><x-badge :warna="$antrean->status_warna">{{ $antrean->status_label }}</x-badge></dd>
                            </div>
                            @if ($antrean->pegawai || $antrean->loket)
                                <div class="sm:col-span-2">
                                    <dt class="text-xs text-slate-400">Loket / Petugas</dt>
                                    <dd class="font-semibold text-slate-800">
                                        {{ $antrean->loket?->nama ?? $antrean->pegawai?->loket?->nama ?? 'Loket Pelayanan' }}
                                        @if ($antrean->pegawai?->user)
                                            · {{ $antrean->pegawai->user->name }}
                                        @endif
                                    </dd>
                                </div>
                            @endif
                            @if ($antrean->catatan)
                                <div class="sm:col-span-2">
                                    <dt class="text-xs text-slate-400">Catatan</dt>
                                    <dd class="text-slate-700">{{ $antrean->catatan }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 sm:col-span-2">
                        <div class="rounded-lg bg-white p-2 shadow-xs">
                            {!! $qrSvg !!}
                        </div>
                        <p class="mt-2 font-mono text-[11px] font-semibold tracking-wide text-slate-600">{{ $antrean->kode_qr }}</p>
                        <p class="mt-1 text-center text-[11px] text-slate-500">Tunjukkan QR Code ini kepada pegawai saat tiba di kantor.</p>
                    </div>
                </div>

                <div class="border-t border-slate-100 bg-yellow-50/80 px-6 py-3 text-xs text-yellow-900">
                    <strong>Perhatian:</strong> Waktu perkiraan di atas hanya estimasi berdasarkan jumlah antrean pada sesi ini dan
                    <strong>bukan merupakan waktu pelayanan yang dijamin</strong>. Datang lebih awal sesuai sesi Anda (toleransi keterlambatan {{ $toleransiMenit }} menit).
                </div>
            </section>

            {{-- PEMBATALAN --}}
            @if ($antrean->status === 'menunggu')
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm print:hidden">
                    <h2 class="font-bold text-primary-900">Batalkan Reservasi</h2>

                    @if ($bisaDibatalkan)
                        <p class="mt-1 text-sm text-slate-500">
                            Jika berhalangan hadir, Anda dapat membatalkan reservasi ini paling lambat {{ $batasBatalJam }} jam sebelum sesi dimulai agar kuota dapat digunakan peserta lain.
                        </p>

                        <form method="POST" action="{{ route('peserta.antrean.batal', $antrean->id) }}"
                              onsubmit="return confirm('Yakin ingin membatalkan antrean {{ $antrean->nomor_antrean }}?')"
                              class="mt-4 flex flex-wrap gap-2">
                            @csrf
                            <input type="text" name="alasan" maxlength="200" placeholder="Alasan pembatalan (opsional)"
                                   class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                            <button type="submit"
                                    class="rounded-lg bg-danger px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                Batalkan Antrean
                            </button>
                        </form>
                        @error('alasan') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                    @else
                        <p class="mt-2 rounded-lg bg-slate-100 px-4 py-3 text-sm text-slate-600">
                            Batas waktu pembatalan ({{ $batasBatalJam }} jam sebelum sesi dimulai) telah lewat sehingga reservasi tidak dapat dibatalkan secara mandiri.
                        </p>
                    @endif
                </section>
            @endif

            {{-- PENILAIAN LAYANAN --}}
            @if ($antrean->status === 'selesai')
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm print:hidden">
                    <h2 class="font-bold text-primary-900">Penilaian Layanan</h2>

                    @if ($antrean->penilaian)
                        <p class="mt-3 text-sm text-slate-600">
                            Nilai Anda: <strong>{{ $antrean->penilaian->rating }}/5</strong>
                            @if ($antrean->penilaian->komentar)
                                <br><span class="whitespace-pre-line text-slate-500">{{ $antrean->penilaian->komentar }}</span>
                            @endif
                        </p>
                    @else
                        <form method="POST" action="{{ route('peserta.antrean.nilai', $antrean->id) }}" class="mt-3 space-y-3">
                            @csrf
                            <div class="flex gap-4">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="flex items-center gap-1.5 text-sm">
                                        <input type="radio" name="rating" value="{{ $i }}" @checked((int) old('rating') === $i) required> {{ $i }}
                                    </label>
                                @endfor
                            </div>
                            <p class="text-xs text-slate-500">1 = sangat kurang, 5 = sangat baik.</p>
                            @error('rating') <p class="text-xs text-danger">{{ $message }}</p> @enderror

                            <textarea name="komentar" rows="2" maxlength="500" placeholder="Komentar (opsional)"
                                      class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">{{ old('komentar') }}</textarea>
                            @error('komentar') <p class="text-xs text-danger">{{ $message }}</p> @enderror

                            <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                                Kirim Penilaian
                            </button>
                        </form>
                    @endif
                </section>
            @endif
        </div>

        {{-- TIMELINE --}}
        <aside class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-bold text-primary-900">Perkembangan Antrean</h2>
            @include('peserta.antrean._timeline', ['riwayat' => $antrean->riwayat])
        </aside>
    </div>
@endsection
