@extends('layouts.peserta')

@section('title', 'Ajukan Pengaduan')

@section('content')
    <a href="{{ route('peserta.pengaduan.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
    <h1 class="mt-2 text-2xl font-bold text-primary-900">Ajukan Pengaduan</h1>
    <p class="mt-1 text-sm text-slate-500">Jelaskan masalah Anda sejelas mungkin. Kolom bertanda * wajib diisi.</p>

    <form method="POST" action="{{ route('peserta.pengaduan.store') }}" enctype="multipart/form-data"
          class="mt-6 max-w-3xl space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        <div>
            <label for="kategori_id" class="block text-sm font-medium text-slate-700">Kategori <span class="text-danger">*</span></label>
            <select id="kategori_id" name="kategori_id" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                <option value="">- Pilih kategori -</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected((string) old('kategori_id') === (string) $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            @error('kategori_id') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="judul" class="block text-sm font-medium text-slate-700">Judul pengaduan <span class="text-danger">*</span></label>
            <input id="judul" name="judul" type="text" value="{{ old('judul') }}" maxlength="200" required
                   class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
            @error('judul') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi <span class="text-danger">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="7" maxlength="5000" required
                      class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">{{ old('deskripsi') }}</textarea>
            <p class="mt-1 text-xs text-slate-500">Minimal 20 karakter. Jangan menulis password atau data rahasia lain.</p>
            @error('deskripsi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="lampiran" class="block text-sm font-medium text-slate-700">Bukti pendukung (opsional)</label>
            <input id="lampiran" name="lampiran[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf"
                   class="mt-1 block w-full rounded-lg border border-slate-300 bg-white text-sm file:mr-3 file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-medium hover:file:bg-slate-200">
            <p class="mt-1 text-xs text-slate-500">
                JPG, PNG, atau PDF. Maksimal {{ $maksLampiran }} berkas, masing-masing hingga {{ $maksUkuranMb }} MB.
            </p>
            <p id="lampiran-info" class="mt-1 hidden text-xs text-danger"></p>
            @error('lampiran') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            @foreach ($errors->get('lampiran.*') as $pesan)
                <p class="mt-1 text-xs text-danger">{{ $pesan[0] }}</p>
            @endforeach
        </div>

        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                Kirim Pengaduan
            </button>
            <a href="{{ route('peserta.pengaduan.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm hover:bg-slate-100">Batal</a>
        </div>
    </form>

    <script>
        // Pemeriksaan cepat di browser; validasi sebenarnya tetap dilakukan server.
        (function () {
            const input = document.getElementById('lampiran');
            const info = document.getElementById('lampiran-info');
            const maks = {{ $maksLampiran }};
            const maksByte = {{ $maksUkuranMb }} * 1024 * 1024;

            input.addEventListener('change', () => {
                let pesan = '';
                if (input.files.length > maks) pesan = 'Maksimal ' + maks + ' berkas.';
                for (const f of input.files) {
                    if (f.size > maksByte) pesan = '"' + f.name + '" melebihi batas ukuran.';
                }
                info.textContent = pesan;
                info.classList.toggle('hidden', pesan === '');
                if (pesan) input.value = '';
            });
        })();
    </script>
@endsection