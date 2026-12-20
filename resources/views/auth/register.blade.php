@extends('layouts.guest')

@section('title', 'Registrasi Peserta')
@section('width', 'max-w-2xl')

@section('content')
    <h1 class="text-xl font-bold text-primary-900">Registrasi Peserta</h1>
    <p class="mt-1 text-sm text-slate-500">Isi data berikut untuk membuat akun. Kolom bertanda * wajib diisi.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
        @csrf

        <div class="sm:col-span-2">
            <x-field name="name" label="Nama lengkap" required autofocus />
        </div>

        <x-field name="nik" label="NIK" required inputmode="numeric" maxlength="16" hint="16 digit angka" />
        <x-field name="no_kpj" label="Nomor KPJ" inputmode="numeric" hint="Opsional" />

        <x-field name="email" label="Email" type="email" required autocomplete="username" />
        <x-field name="no_hp" label="Nomor HP" type="tel" required placeholder="081234567890" />

        <x-field name="tanggal_lahir" label="Tanggal lahir" type="date" />

        <div>
            <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700">Jenis kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin"
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                <option value="">- Pilih -</option>
                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
            </select>
            @error('jenis_kelamin') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="alamat" class="block text-sm font-medium text-slate-700">Alamat</label>
            <textarea id="alamat" name="alamat" rows="2"
                      class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">{{ old('alamat') }}</textarea>
            @error('alamat') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        <x-field name="password" label="Password" type="password" required autocomplete="new-password"
                 hint="Minimal 8 karakter, kombinasi huruf dan angka" />
        <x-field name="password_confirmation" label="Konfirmasi password" type="password" required autocomplete="new-password" />

        <div class="sm:col-span-2">
            <button type="submit"
                    class="w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                Daftar
            </button>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-primary-600 hover:underline">Masuk</a>
    </p>
@endsection