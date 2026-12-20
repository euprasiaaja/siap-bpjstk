@extends('layouts.peserta')

@section('title', 'Profil')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Profil Saya</h1>
    <p class="mt-1 text-sm text-slate-500">Perbarui data diri dan keamanan akun Anda.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">

        {{-- DATA DIRI --}}
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="font-bold text-primary-900">Data Diri</h2>

            <form method="POST" action="{{ route('peserta.profil.update') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')

                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-700">Nama lengkap <span class="text-danger">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                    @error('name') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">NIK</label>
                    <input type="text" value="{{ $peserta->nik }}" disabled
                           class="mt-1 block w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
                    <p class="mt-1 text-xs text-slate-500">NIK tidak dapat diubah.</p>
                </div>

                <div>
                    <label for="no_kpj" class="block text-sm font-medium text-slate-700">Nomor KPJ</label>
                    <input id="no_kpj" name="no_kpj" type="text" inputmode="numeric" value="{{ old('no_kpj', $peserta->no_kpj) }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                    @error('no_kpj') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email <span class="text-danger">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                    @error('email') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="no_hp" class="block text-sm font-medium text-slate-700">Nomor HP <span class="text-danger">*</span></label>
                    <input id="no_hp" name="no_hp" type="tel" value="{{ old('no_hp', $peserta->no_hp) }}" required
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                    @error('no_hp') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tanggal_lahir" class="block text-sm font-medium text-slate-700">Tanggal lahir</label>
                    <input id="tanggal_lahir" name="tanggal_lahir" type="date"
                           value="{{ old('tanggal_lahir', optional($peserta->tanggal_lahir)->format('Y-m-d')) }}"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                    @error('tanggal_lahir') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700">Jenis kelamin</label>
                    @php $jk = old('jenis_kelamin', $peserta->jenis_kelamin); @endphp
                    <select id="jenis_kelamin" name="jenis_kelamin"
                            class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                        <option value="">- Pilih -</option>
                        <option value="L" @selected($jk === 'L')>Laki-laki</option>
                        <option value="P" @selected($jk === 'P')>Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="alamat" class="block text-sm font-medium text-slate-700">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"
                              class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">{{ old('alamat', $peserta->alamat) }}</textarea>
                    @error('alamat') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <button type="submit"
                            class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        {{-- GANTI PASSWORD --}}
        <section class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">Ganti Password</h2>

            <form method="POST" action="{{ route('peserta.profil.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="password_lama" class="block text-sm font-medium text-slate-700">Password lama</label>
                    <input id="password_lama" name="password_lama" type="password" required autocomplete="current-password"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                    @error('password_lama') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                    <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter, kombinasi huruf dan angka.</p>
                    @error('password') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Konfirmasi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Ganti Password
                </button>
            </form>
        </section>
    </div>
@endsection