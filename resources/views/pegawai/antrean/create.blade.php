@extends('layouts.pegawai')

@section('title', 'Input Antrean Langsung')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Input Antrean Langsung</h1>
    <p class="mt-1 text-sm text-slate-500">Daftarkan peserta yang datang langsung ke kantor menggunakan kuota jadwal aktif hari ini.</p>

    @if (session('antrean_baru'))
        @php $ab = session('antrean_baru'); @endphp
        <div class="mt-6 rounded-xl border border-green-300 bg-green-50 p-5 text-green-900 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-green-700">Tiket Antrean Langsung Terbit</p>
            <div class="mt-2 flex flex-wrap items-baseline gap-4">
                <span class="font-mono text-3xl font-extrabold text-primary-900">{{ $ab['nomor_antrean'] }}</span>
                <span class="text-sm font-semibold">{{ $ab['nama'] }}</span>
            </div>
            <p class="mt-1 text-xs text-green-800">
                {{ $ab['layanan'] }} · Sesi {{ $ab['sesi'] }} · Perkiraan {{ $ab['estimasi'] }} (bukan jaminan) · Kode: <span class="font-mono">{{ $ab['kode_qr'] }}</span>
            </p>
        </div>
    @endif

    @if (! $pegawai->loket || ! $pegawai->loket->is_active || $pegawai->loket->jenisLayanan->isEmpty())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">
            Anda belum ditempatkan pada loket aktif atau loket Anda belum memiliki jenis layanan. Hubungi Admin terlebih dahulu.
        </div>
    @else
        <form method="POST" action="{{ route('pegawai.antrean.store') }}"
              class="mt-6 max-w-3xl space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-800">
                    1. Pilih Jadwal Layanan Aktif Hari Ini ({{ $pegawai->loket->nama }}) <span class="text-danger">*</span>
                </label>

                @if ($jadwalHariIni->isEmpty())
                    <p class="mt-2 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-yellow-900">
                        Tidak ada jadwal aktif hari ini untuk jenis layanan pada loket Anda. Minta Admin membuat/mengaktifkan jadwal hari ini.
                    </p>
                @else
                    <div class="mt-2 grid gap-3 sm:grid-cols-2">
                        @foreach ($jadwalHariIni as $j)
                            @php $tersedia = $j->sisa_kuota_aktual > 0 && ! $j->sudah_lewat; @endphp
                            <label class="relative flex flex-col rounded-xl border p-4 transition {{ $tersedia ? 'cursor-pointer border-slate-200 hover:border-primary-500 has-checked:border-primary-700 has-checked:bg-primary-50/70' : 'cursor-not-allowed border-slate-200 bg-slate-100 opacity-65' }}">
                                <input type="radio" name="jadwal_layanan_id" value="{{ $j->id }}" class="sr-only"
                                       @disabled(! $tersedia)
                                       @checked((string) old('jadwal_layanan_id') === (string) $j->id) required>
                                <div class="flex items-center justify-between">
                                    <span class="rounded bg-primary-700 px-2 py-0.5 text-xs font-bold text-white">{{ $j->jenisLayanan->kode }}</span>
                                    <span class="text-xs font-semibold {{ $tersedia ? 'text-green-700' : 'text-red-700' }}">
                                        @if ($j->sudah_lewat)
                                            Sesi berakhir
                                        @elseif ($j->sisa_kuota_aktual <= 0)
                                            Kuota penuh
                                        @else
                                            Sisa {{ $j->sisa_kuota_aktual }}/{{ $j->kuota }}
                                        @endif
                                    </span>
                                </div>
                                <p class="mt-2 text-sm font-semibold text-slate-800">{{ $j->jenisLayanan->nama }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $j->nama_sesi ? $j->nama_sesi.' · ' : '' }}
                                    {{ substr((string) $j->jam_mulai, 0, 5) }}–{{ substr((string) $j->jam_selesai, 0, 5) }} WIB
                                </p>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">2. Data Pengunjung</p>
                <p class="mt-0.5 text-xs text-slate-500">Isi NIK jika pengunjung sudah memiliki akun peserta, atau isi Nama dan Nomor HP.</p>
                <div class="mt-3 grid gap-4 sm:grid-cols-3">
                    <x-field name="nik_peserta" label="NIK Peserta (opsional)" inputmode="numeric" maxlength="16" placeholder="16 digit NIK" />
                    <x-field name="nama_pengunjung" label="Nama Pengunjung" maxlength="150" placeholder="Jika tanpa NIK akun" />
                    <x-field name="no_hp_pengunjung" label="No. HP Pengunjung" type="tel" placeholder="081234567890" />
                </div>
            </div>

            <x-field name="catatan" label="Catatan / Keperluan (opsional)" maxlength="255" />

            <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                Terbitkan Nomor Antrean
            </button>
        </form>
    @endif
@endsection
