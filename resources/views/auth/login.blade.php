@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h1 class="text-xl font-bold text-primary-900">Masuk</h1>
    <p class="mt-1 text-sm text-slate-500">Silakan masuk untuk menggunakan layanan.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
        @csrf

        <x-field name="email" label="Email" type="email" required autofocus autocomplete="username" />
        <x-field name="password" label="Password" type="password" required autocomplete="current-password" />

        <div class="flex items-center justify-between gap-2 text-sm">
            <label class="flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Ingat saya
            </label>

            <a href="{{ route('password.request') }}" class="font-medium text-primary-600 hover:underline">
                Lupa kata sandi?
            </a>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-primary-600 hover:underline">Daftar sebagai peserta</a>
    </p>
@endsection