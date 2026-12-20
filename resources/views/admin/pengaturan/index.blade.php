@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Pengaturan Sistem</h1>
    <p class="mt-1 text-sm text-slate-500">Parameter operasional antrean dan pengaduan yang berlaku di seluruh aplikasi.</p>

    <form method="POST" action="{{ route('admin.pengaturan.update') }}"
          class="mt-6 grid max-w-3xl gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2">
        @csrf
        @method('PUT')

        <x-field name="toleransi_terlambat_menit"
                 label="Toleransi Keterlambatan Antrean (menit)"
                 type="number" min="0" max="120"
                 :value="$pengaturan->get('toleransi_terlambat_menit')?->nilai ?? 15"
                 required />

        <x-field name="batas_pembatalan_jam"
                 label="Batas Pembatalan Sebelum Sesi (jam)"
                 type="number" min="0" max="48"
                 :value="$pengaturan->get('batas_pembatalan_jam')?->nilai ?? 2"
                 required />

        <x-field name="maks_reservasi_aktif_per_hari"
                 label="Maks. Reservasi Aktif per Peserta per Hari"
                 type="number" min="1" max="10"
                 :value="$pengaturan->get('maks_reservasi_aktif_per_hari')?->nilai ?? 1"
                 required />

        <x-field name="jarak_pesan_antrean_hari"
                 label="Batas Hari Reservasi ke Depan (hari)"
                 type="number" min="1" max="90"
                 :value="$pengaturan->get('jarak_pesan_antrean_hari')?->nilai ?? 14"
                 required />

        <x-field name="maks_lampiran"
                 label="Maks. Jumlah Lampiran Pengaduan"
                 type="number" min="1" max="10"
                 :value="$pengaturan->get('maks_lampiran')?->nilai ?? 3"
                 required />

        <x-field name="maks_ukuran_lampiran_kb"
                 label="Maks. Ukuran Tiap Lampiran (KB)"
                 type="number" min="256" max="10240"
                 :value="$pengaturan->get('maks_ukuran_lampiran_kb')?->nilai ?? 2048"
                 hint="1024 KB = 1 MB"
                 required />

        <div class="sm:col-span-2">
            <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                Simpan Pengaturan
            </button>
        </div>
    </form>
@endsection
