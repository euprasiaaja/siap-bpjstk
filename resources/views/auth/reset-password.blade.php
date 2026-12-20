@extends('layouts.guest')

@section('title', 'Atur Ulang Kata Sandi')

@section('content')
    <h1 class="text-xl font-bold text-primary-900">Atur Ulang Kata Sandi</h1>
    <p class="mt-1 text-sm text-slate-500">
        Buat kata sandi baru untuk akun SIAP BPJSTK Anda.
    </p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <x-field name="email" label="Email" type="email" :value="$email" required autocomplete="email" />

        <x-field name="password"
                 label="Kata Sandi Baru"
                 type="password"
                 required
                 autofocus
                 autocomplete="new-password"
                 hint="Minimal 8 karakter dengan kombinasi huruf dan angka." />

        <x-field name="password_confirmation"
                 label="Konfirmasi Kata Sandi Baru"
                 type="password"
                 required
                 autocomplete="new-password" />

        <button type="submit"
                class="w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-900">
            Simpan Kata Sandi Baru
        </button>
    </form>
@endsection
