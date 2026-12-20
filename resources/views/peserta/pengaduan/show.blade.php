@extends('layouts.peserta')

@section('title', 'Detail '.$pengaduan->nomor_tiket)

@section('content')
    <a href="{{ route('peserta.pengaduan.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Daftar pengaduan
    </a>

    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-mono text-2xl font-bold text-primary-900">{{ $pengaduan->nomor_tiket }}</h1>
        <x-badge :warna="$pengaduan->status_warna">{{ $pengaduan->status_label }}</x-badge>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">

            {{-- ISI PENGADUAN --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $pengaduan->kategori->nama }}</p>
                <h2 class="mt-1 text-lg font-bold text-slate-800">{{ $pengaduan->judul }}</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $pengaduan->deskripsi }}</p>
                <p class="mt-4 text-xs text-slate-400">Diajukan {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>

                @if ($pengaduan->status === 'ditolak' && $pengaduan->alasan_penolakan)
                    <div class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Alasan penolakan</p>
                        <p class="mt-0.5 whitespace-pre-line">{{ $pengaduan->alasan_penolakan }}</p>
                    </div>
                @endif

                @if ($pengaduan->lampiran->isNotEmpty())
                    <div class="mt-5 border-t border-slate-100 pt-4">
                        <p class="text-sm font-semibold text-slate-700">Lampiran</p>
                        <ul class="mt-2 space-y-2">
                            @foreach ($pengaduan->lampiran as $l)
                                <li>
                                    <a href="{{ route('peserta.pengaduan.lampiran', [$pengaduan->id, $l->id]) }}"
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

            {{-- TANGGAPAN --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-primary-900">Tanggapan</h2>

                <div class="mt-4 space-y-4">
                    @forelse ($pengaduan->tanggapan as $t)
                        @php $dariSaya = $t->user_id === auth()->id(); @endphp
                        <div class="flex {{ $dariSaya ? 'justify-end' : '' }}">
                            <div class="max-w-[85%] rounded-xl px-4 py-3 text-sm {{ $dariSaya ? 'bg-primary-50' : 'bg-slate-100' }}">
                                <p class="text-xs font-semibold {{ $dariSaya ? 'text-primary-700' : 'text-slate-600' }}">
                                    {{ $dariSaya ? 'Anda' : 'Petugas' }}
                                </p>
                                <p class="mt-1 whitespace-pre-line text-slate-700">{{ $t->isi }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">{{ $t->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Belum ada tanggapan dari petugas.</p>
                    @endforelse
                </div>

                @if ($pengaduan->status === 'menunggu_peserta')
                    <form method="POST" action="{{ route('peserta.pengaduan.balas', $pengaduan->id) }}" class="mt-5 border-t border-slate-100 pt-4">
                        @csrf
                        <p class="mb-2 rounded-lg bg-yellow-50 px-3 py-2 text-sm text-yellow-800">
                            Petugas menunggu informasi dari Anda. Silakan balas di bawah ini.
                        </p>
                        <textarea name="isi" rows="3" required maxlength="2000" placeholder="Tulis balasan Anda"
                                  class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">{{ old('isi') }}</textarea>
                        @error('isi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                        <button type="submit" class="mt-3 rounded-lg bg-primary-700 px-5 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                            Kirim Balasan
                        </button>
                    </form>
                @endif
            </section>

            {{-- PENILAIAN --}}
            @if ($pengaduan->status === 'selesai')
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="font-bold text-primary-900">Penilaian Layanan</h2>

                    @if ($pengaduan->penilaian)
                        <p class="mt-3 text-sm text-slate-600">
                            Nilai Anda: <strong>{{ $pengaduan->penilaian->rating }}/5</strong>
                            @if ($pengaduan->penilaian->komentar)
                                <br><span class="whitespace-pre-line text-slate-500">{{ $pengaduan->penilaian->komentar }}</span>
                            @endif
                        </p>
                    @else
                        <form method="POST" action="{{ route('peserta.pengaduan.nilai', $pengaduan->id) }}" class="mt-3 space-y-3">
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
            <h2 class="mb-4 font-bold text-primary-900">Perkembangan</h2>
            @include('peserta.pengaduan._timeline', ['riwayat' => $pengaduan->riwayat])
        </aside>
    </div>
@endsection