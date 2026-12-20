@extends('layouts.pegawai')

@section('title', 'Validasi QR Antrean')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Validasi QR Code Antrean</h1>
    <p class="mt-1 text-sm text-slate-500">Pindai atau masukkan kode QR tiket peserta sesuai layanan pada loket Anda.</p>

    @if (! $pegawai->loket || ! $pegawai->loket->is_active || $pegawai->loket->jenisLayanan->isEmpty())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">
            Anda belum ditempatkan pada loket aktif atau loket Anda belum memiliki jenis layanan. Validasi QR tidak dapat dilakukan sebelum Admin mengatur penempatan loket Anda.
        </div>
    @else
        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    {{ $pegawai->loket->nama }} · Layanan: {{ $pegawai->loket->jenisLayanan->pluck('kode')->implode(', ') }}
                </p>
                <h2 class="mt-1 font-bold text-primary-900">Masukkan / Pindai Kode QR</h2>

                <form method="POST" action="{{ route('pegawai.antrean.validasi.proses') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="kode_qr" class="block text-sm font-medium text-slate-700">Kode QR Tiket</label>
                        <input id="kode_qr" name="kode_qr" type="text" value="{{ old('kode_qr') }}" autofocus required maxlength="64"
                               placeholder="QR-XXXXXXXXXXXXXXXXXXXXXXXX"
                               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 font-mono text-sm uppercase focus:border-primary-500 focus:outline-none">
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                        Validasi Kehadiran
                    </button>
                </form>

                @if (session('antrean_valid'))
                    @php $v = session('antrean_valid'); @endphp
                    <div class="mt-6 rounded-xl border border-green-300 bg-green-50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-green-700">Tiket Tervalidasi</p>
                        <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-mono text-3xl font-extrabold text-primary-900">{{ $v['nomor_antrean'] }}</p>
                                <p class="text-sm font-semibold text-slate-800">{{ $v['nama'] }}</p>
                                <p class="text-xs text-slate-600">{{ $v['layanan'] }} · Sesi {{ $v['sesi'] }} (Perkiraan {{ $v['estimasi'] }})</p>
                            </div>
                            <form method="POST" action="{{ route('pegawai.antrean.panggil', $v['id']) }}">
                                @csrf
                                <button type="submit" class="rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                                    Panggil Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-bold text-primary-900">Baru Divalidasi Hari Ini</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($tervalidasiHariIni as $a)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div>
                                <p class="font-mono text-sm font-bold text-primary-900">{{ $a->nomor_antrean }}</p>
                                <p class="text-xs text-slate-600">{{ $a->nama_pemilik }} · {{ $a->jenisLayanan->nama }}</p>
                                <p class="text-[11px] text-slate-400">Divalidasi {{ $a->divalidasi_at->translatedFormat('H:i') }} WIB</p>
                            </div>
                            <x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge>
                        </div>
                    @empty
                        <p class="px-5 py-10 text-center text-sm text-slate-400">Belum ada QR yang divalidasi hari ini.</p>
                    @endforelse
                </div>
            </section>
        </div>
    @endif
@endsection
