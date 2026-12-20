@extends('layouts.pegawai')

@section('title', 'Input Pengaduan Langsung')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Input Pengaduan Langsung</h1>
    <p class="mt-1 text-sm text-slate-500">Catat pengaduan peserta yang datang langsung ke kantor. Status awal adalah Baru untuk diverifikasi dan ditugaskan oleh Admin.</p>

    @if (session('tiket_baru'))
        @php $t = session('tiket_baru'); @endphp
        <div class="mt-6 rounded-xl border border-green-300 bg-green-50 p-5 text-green-900 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-green-700">Tiket Pengaduan Langsung Berhasil Dibuat</p>
            <p class="mt-1 font-mono text-2xl font-extrabold">{{ $t['nomor_tiket'] }}</p>
            <p class="mt-1 text-sm">Pelapor: <strong>{{ $t['pelapor'] }}</strong> · {{ $t['judul'] }}</p>
            <p class="mt-1 text-xs text-green-800">Berikan nomor tiket di atas kepada pelapor sebagai bukti pencatatan.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('pegawai.pengaduan.store') }}" enctype="multipart/form-data"
          class="mt-6 max-w-3xl space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        <div class="rounded-lg bg-slate-50 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Identitas Pelapor</p>
            <p class="mt-0.5 text-xs text-slate-500">Jika pelapor sudah memiliki akun peserta, masukkan NIK 16 digit. Jika belum, kosongkan NIK dan isi Nama serta Nomor HP.</p>

            <div class="mt-3 grid gap-4 sm:grid-cols-3">
                <x-field name="nik_peserta" label="NIK Peserta Terdaftar (opsional)" inputmode="numeric" maxlength="16" placeholder="16 digit NIK" />
                <x-field name="nama_pelapor" label="Nama Pelapor" maxlength="150" placeholder="Jika tanpa NIK akun" />
                <x-field name="no_hp_pelapor" label="No. HP Pelapor" type="tel" placeholder="081234567890" />
            </div>
        </div>

        <div>
            <label for="kategori_id" class="block text-sm font-medium text-slate-700">Kategori Pengaduan <span class="text-danger">*</span></label>
            <select id="kategori_id" name="kategori_id" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">- Pilih kategori -</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected((string) old('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>

        <x-field name="judul" label="Judul Pengaduan" required maxlength="200" />

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi Pengaduan <span class="text-danger">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required maxlength="5000"
                      class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('deskripsi') }}</textarea>
            <p class="mt-1 text-xs text-slate-500">Minimal 20 karakter.</p>
        </div>

        <div>
            <label for="lampiran" class="block text-sm font-medium text-slate-700">Lampiran Bukti (opsional)</label>
            <input id="lampiran" name="lampiran[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf"
                   class="mt-1 block w-full rounded-lg border border-slate-300 bg-white text-sm file:mr-3 file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-medium">
            <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau PDF. Maksimal {{ $maksLampiran }} berkas hingga {{ $maksUkuranMb }} MB.</p>
        </div>

        <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
            Simpan Pengaduan Langsung
        </button>
    </form>
@endsection
