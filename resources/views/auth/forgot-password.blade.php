@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi')

@section('content')
    <h1 class="text-xl font-bold text-primary-900">Lupa Kata Sandi</h1>
    <p class="mt-1 text-sm text-slate-500">
        Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <x-field name="email" label="Email" type="email" required autofocus autocomplete="email" />

        <button type="submit"
                class="w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-900">
            Kirim Tautan Atur Ulang
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah ingat kata sandi?
        <a href="{{ route('login') }}" class="font-semibold text-primary-600 hover:underline">Kembali ke halaman Masuk</a>
    </p>
@endsection
