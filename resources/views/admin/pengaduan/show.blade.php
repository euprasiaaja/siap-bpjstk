@extends('layouts.admin')

@section('title', 'Pengaduan '.$pengaduan->nomor_tiket)

@section('content')
    <a href="{{ route('admin.pengaduan.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Data Pengaduan
    </a>

    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-mono text-2xl font-bold text-primary-900">{{ $pengaduan->nomor_tiket }}</h1>
        <x-badge :warna="$pengaduan->status_warna">{{ $pengaduan->status_label }}</x-badge>
        <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-medium uppercase text-slate-700">{{ $pengaduan->sumber }}</span>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">

            {{-- DETAIL PENGADUAN --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $pengaduan->kategori->nama }}</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-800">{{ $pengaduan->judul }}</h2>
                    </div>
                    <p class="text-xs text-slate-400">{{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>

                <div class="mt-3 rounded-lg bg-slate-50 px-4 py-2.5 text-xs text-slate-600">
                    Pelapor: <strong>{{ $pengaduan->nama_pemohon }}</strong>
                    @if ($pengaduan->peserta)
                        · NIK: <span class="font-mono">{{ $pengaduan->peserta->nik }}</span>
                        · HP: {{ $pengaduan->peserta->no_hp }}
                    @elseif ($pengaduan->no_hp_pelapor)
                        · HP: {{ $pengaduan->no_hp_pelapor }}
                    @endif
                </div>

                <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $pengaduan->deskripsi }}</p>

                @if ($pengaduan->status === 'ditolak' && $pengaduan->alasan_penolakan)
                    <div class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Alasan Penolakan</p>
                        <p class="mt-0.5 whitespace-pre-line">{{ $pengaduan->alasan_penolakan }}</p>
                    </div>
                @endif

                @if ($pengaduan->lampiran->isNotEmpty())
                    <div class="mt-5 border-t border-slate-100 pt-4">
                        <p class="text-sm font-semibold text-slate-700">Lampiran Bukti</p>
                        <ul class="mt-2 space-y-2">
                            @foreach ($pengaduan->lampiran as $l)
                                <li>
                                    <a href="{{ route('admin.pengaduan.lampiran', [$pengaduan->id, $l->id]) }}"
                                       class="inline-flex items-center gap-2 text-sm text-primary-600 hover:underline">
                                        <i data-lucide="paperclip" class="h-4 w-4"></i>
                                        {{ $l->nama_asli }}
                                        <span class="text-xs text-slate-400">({{ number_format($l->ukuran / 1024, 0) }} KB)</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            {{-- PANEL VERIFIKASI & PENUGASAN ADMIN --}}
            @if ($pengaduan->bisaDiverifikasi())
                <section class="rounded-xl border border-primary-100 bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-primary-900">Verifikasi & Penugasan Admin</h2>
                    <p class="mt-1 text-xs text-slate-500">Admin memverifikasi pengaduan, menyetujui sekaligus menugaskan kepada pegawai, atau menolak dengan alasan wajib.</p>

                    @if ($pengaduan->status === 'baru')
                        <form method="POST" action="{{ route('admin.pengaduan.verifikasi', $pengaduan->id) }}" class="mt-4 border-b border-slate-100 pb-4">
                            @csrf
                            <button type="submit" class="rounded-lg border border-yellow-400 bg-yellow-50 px-4 py-2 text-xs font-semibold text-yellow-900 hover:bg-yellow-100">
                                Tandai Sedang Diverifikasi (Menunggu Verifikasi)
                            </button>
                        </form>
                    @endif

                    <div class="mt-4 grid gap-6 md:grid-cols-2">
                        {{-- SETUJUI & TUGASKAN --}}
                        <form method="POST" action="{{ route('admin.pengaduan.tugaskan', $pengaduan->id) }}" class="space-y-3 rounded-lg bg-slate-50 p-4">
                            @csrf
                            <h3 class="text-sm font-bold text-primary-900">Setujui & Tugaskan ke Pegawai</h3>
                            <div>
                                <label for="pegawai_id" class="block text-xs font-medium text-slate-700">Pilih Pegawai <span class="text-danger">*</span></label>
                                <select id="pegawai_id" name="pegawai_id" required
                                        class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">- Pilih pegawai -</option>
                                    @foreach ($pegawaiList as $pg)
                                        <option value="{{ $pg->id }}" @selected((string) old('pegawai_id') === (string) $pg->id)>
                                            {{ $pg->user->name }} {{ $pg->loket ? '('.$pg->loket->nama.')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="catatan" class="block text-xs font-medium text-slate-700">Catatan penugasan (opsional)</label>
                                <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}" maxlength="255"
                                       class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                                Setujui & Tugaskan (Diproses)
                            </button>
                        </form>

                        {{-- TOLAK --}}
                        <form method="POST" action="{{ route('admin.pengaduan.tolak', $pengaduan->id) }}"
                              onsubmit="return confirm('Yakin menolak pengaduan ini?')"
                              class="space-y-3 rounded-lg bg-red-50/70 p-4">
                            @csrf
                            <h3 class="text-sm font-bold text-red-900">Tolak Pengaduan</h3>
                            <div>
                                <label for="alasan_penolakan" class="block text-xs font-medium text-red-900">
                                    Alasan Penolakan <span class="text-danger">*</span>
                                </label>
                                <textarea id="alasan_penolakan" name="alasan_penolakan" rows="4" required minlength="5" maxlength="1000"
                                          placeholder="Jelaskan alasan penolakan agar diketahui peserta"
                                          class="mt-1 block w-full rounded-lg border border-red-200 bg-white px-3 py-2 text-sm">{{ old('alasan_penolakan') }}</textarea>
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-danger px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                Tolak Pengaduan
                            </button>
                        </form>
                    </div>
                </section>
            @endif

            {{-- TANGGAPAN --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-primary-900">Percakapan Tanggapan</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($pengaduan->tanggapan as $t)
                        <div class="rounded-lg bg-slate-50 px-4 py-3 text-sm">
                            <p class="text-xs font-semibold text-slate-700">
                                {{ $t->user->name }} <span class="capitalize text-slate-400">({{ $t->user->role }})</span>
                                · <span class="font-normal text-slate-400">{{ $t->created_at->translatedFormat('d M Y, H:i') }}</span>
                            </p>
                            <p class="mt-1 whitespace-pre-line text-slate-700">{{ $t->isi }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Belum ada tanggapan.</p>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- SIDEBAR DETAIL & RIWAYAT --}}
        <aside class="space-y-6">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-primary-900">Informasi Penanganan</h2>
                <dl class="mt-3 space-y-2.5 text-sm">
                    <div>
                        <dt class="text-xs text-slate-400">Verifikator</dt>
                        <dd class="font-medium">{{ $pengaduan->verifikator?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Pegawai Ditugaskan</dt>
                        <dd class="font-medium">
                            {{ $pengaduan->pegawai?->user?->name ?? '-' }}
                            @if ($pengaduan->pegawai?->loket)
                                <span class="text-xs text-slate-400">({{ $pengaduan->pegawai->loket->nama }})</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Waktu Penugasan</dt>
                        <dd>{{ $pengaduan->ditugaskan_at?->translatedFormat('d M Y, H:i') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-400">Waktu Selesai</dt>
                        <dd>{{ $pengaduan->selesai_at?->translatedFormat('d M Y, H:i') ?? '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 font-bold text-primary-900">Riwayat Status</h2>
                <ol class="relative space-y-4 border-l-2 border-slate-200 pl-5">
                    @foreach ($pengaduan->riwayat as $r)
                        <li class="relative">
                            <span class="absolute -left-[25px] top-1 h-2.5 w-2.5 rounded-full {{ $loop->last ? 'bg-primary-700' : 'bg-slate-300' }}"></span>
                            <p class="text-xs font-bold text-slate-800">{{ \App\Models\Pengaduan::STATUS[$r->status_baru] ?? $r->status_baru }}</p>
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
            </section>
        </aside>
    </div>
@endsection
