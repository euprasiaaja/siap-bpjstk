@extends('layouts.pegawai')

@section('title', 'Profil Pegawai')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Profil Pegawai</h1>
    <p class="mt-1 text-sm text-slate-500">Perbarui informasi akun dan keamanan password Anda.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="font-bold text-primary-900">Data Pegawai</h2>

            <form method="POST" action="{{ route('pegawai.profil.update') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')

                <div class="sm:col-span-2">
                    <x-field name="name" label="Nama lengkap" :value="$user->name" required />
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">NIP</label>
                    <input type="text" value="{{ $pegawai->nip }}" disabled
                           class="mt-1 block w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Penempatan Loket</label>
                    <input type="text"
                           value="{{ $pegawai->loket ? $pegawai->loket->nama.' ('.$pegawai->loket->jenisLayanan->pluck('kode')->implode(', ').')' : 'Belum ditempatkan' }}"
                           disabled
                           class="mt-1 block w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
                    <p class="mt-1 text-xs text-slate-500">Diatur oleh Admin.</p>
                </div>

                <x-field name="email" label="Email" type="email" :value="$user->email" required />
                <x-field name="no_hp" label="Nomor HP" type="tel" :value="$pegawai->no_hp" />

                <div class="sm:col-span-2">
                    <x-field name="jabatan" label="Jabatan" :value="$pegawai->jabatan" />
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        <section class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">Ganti Password</h2>
            <form method="POST" action="{{ route('pegawai.profil.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <x-field name="password_lama" label="Password lama" type="password" required autocomplete="current-password" />
                <x-field name="password" label="Password baru" type="password" required autocomplete="new-password" hint="Minimal 8 karakter, kombinasi huruf dan angka" />
                <x-field name="password_confirmation" label="Konfirmasi password baru" type="password" required autocomplete="new-password" />

                <button type="submit" class="w-full rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Ganti Password
                </button>
            </form>
        </section>
    </div>
@endsection
