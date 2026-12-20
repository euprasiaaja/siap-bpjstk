@extends('layouts.admin')

@section('title', $pegawai ? 'Edit Pegawai' : 'Tambah Pegawai')

@section('content')
    <a href="{{ route('admin.pegawai.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Data Pegawai
    </a>
    <h1 class="mt-2 text-2xl font-bold text-primary-900">
        {{ $pegawai ? 'Edit Pegawai: '.$pegawai->user->name : 'Tambah Pegawai Baru' }}
    </h1>

    <form method="POST"
          action="{{ $pegawai ? route('admin.pegawai.update', $pegawai->id) : route('admin.pegawai.store') }}"
          class="mt-6 grid max-w-3xl gap-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2">
        @csrf
        @if ($pegawai) @method('PUT') @endif

        <div class="sm:col-span-2">
            <x-field name="name" label="Nama lengkap" :value="$pegawai?->user->name" required />
        </div>

        <x-field name="email" label="Email" type="email" :value="$pegawai?->user->email" required />
        <x-field name="nip" label="NIP" :value="$pegawai?->nip" required />
        <x-field name="jabatan" label="Jabatan" :value="$pegawai?->jabatan" placeholder="Customer Service" />
        <x-field name="no_hp" label="Nomor HP" type="tel" :value="$pegawai?->no_hp" placeholder="081234567890" />

        <div class="sm:col-span-2">
            <label for="loket_id" class="block text-sm font-medium text-slate-700">Penempatan Loket Pelayanan</label>
            @php $loketDipilih = old('loket_id', $pegawai?->loket_id); @endphp
            <select id="loket_id" name="loket_id"
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                <option value="">- Belum ditempatkan pada loket -</option>
                @foreach ($loketList as $l)
                    <option value="{{ $l->id }}" @selected((string) $loketDipilih === (string) $l->id)>
                        {{ $l->nama }} ({{ $l->jenisLayanan->pluck('kode')->implode(', ') ?: 'tanpa layanan' }})
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Pegawai hanya dapat memvalidasi QR Code, memanggil, dan mencatat antrean sesuai jenis layanan pada loketnya.</p>
            @error('loket_id') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <x-field name="password"
                 :label="$pegawai ? 'Password baru (kosongkan jika tidak diganti)' : 'Password'"
                 type="password"
                 :required="! $pegawai"
                 hint="Minimal 8 karakter, kombinasi huruf dan angka" />

        <x-field name="password_confirmation"
                 :label="$pegawai ? 'Konfirmasi password baru' : 'Konfirmasi password'"
                 type="password"
                 :required="! $pegawai" />

        <div class="flex gap-3 sm:col-span-2">
            <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                {{ $pegawai ? 'Simpan Perubahan' : 'Buat Akun Pegawai' }}
            </button>
            <a href="{{ route('admin.pegawai.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm hover:bg-slate-100">Batal</a>
        </div>
    </form>
@endsection
