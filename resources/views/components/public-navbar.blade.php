@props([
    'kantor' => [],
    'logo' => null,
])

@php
    $pengaduanUrl = auth()->user()?->isPeserta()
        ? route('peserta.pengaduan.create')
        : (auth()->check() ? route('dashboard') : route('login'));

    $antreanUrl = auth()->user()?->isPeserta()
        ? route('peserta.antrean.create')
        : (auth()->check() ? route('dashboard') : route('login'));
@endphp

<header class="sticky top-0 z-40 w-full border-b border-slate-200/80 bg-white/95 backdrop-blur-md">
    <nav aria-label="Navigasi utama" class="flex w-full items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-10 xl:px-14">
        <a href="{{ route('home') }}" class="shrink-0">
            <x-logo size="sm" subjudul="Cabang Medan Kota" frameless />
        </a>

        {{-- Menu Desktop dengan Dropdown --}}
        <ul class="hidden items-center gap-1 text-sm font-medium text-slate-700 lg:flex xl:gap-2">
            <li>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center rounded-lg px-3 py-2 whitespace-nowrap transition hover:bg-surface-blue hover:text-brand-blue">
                    Beranda
                </a>
            </li>

            {{-- Dropdown: Tentang --}}
            <li class="relative" data-dropdown-group>
                <button type="button"
                        data-dropdown-toggle
                        aria-expanded="false"
                        aria-controls="dd-tentang"
                        class="inline-flex items-center gap-1 rounded-lg px-3 py-2 whitespace-nowrap transition hover:bg-surface-blue hover:text-brand-blue">
                    <span>Tentang</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500"></i>
                </button>
                <div id="dd-tentang"
                     data-dropdown-menu
                     class="absolute top-full left-0 hidden w-52 pt-2">
                    <ul class="rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg ring-1 ring-slate-900/5">
                        <li>
                            <a href="{{ route('portal.tentang') }}"
                               class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-surface-blue hover:text-brand-blue">
                                <i data-lucide="building-2" class="h-4 w-4 shrink-0 text-brand-blue"></i>
                                <span>Profil Kantor</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#lokasi"
                               class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-surface-blue hover:text-brand-blue">
                                <i data-lucide="map-pin" class="h-4 w-4 shrink-0 text-brand-green"></i>
                                <span>Lokasi</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Dropdown: Layanan --}}
            <li class="relative" data-dropdown-group>
                <button type="button"
                        data-dropdown-toggle
                        aria-expanded="false"
                        aria-controls="dd-layanan"
                        class="inline-flex items-center gap-1 rounded-lg px-3 py-2 whitespace-nowrap transition hover:bg-surface-blue hover:text-brand-blue">
                    <span>Layanan</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500"></i>
                </button>
                <div id="dd-layanan"
                     data-dropdown-menu
                     class="absolute top-full left-0 hidden w-56 pt-2">
                    <ul class="rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg ring-1 ring-slate-900/5">
                        <li>
                            <a href="{{ $pengaduanUrl }}"
                               class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-surface-blue hover:text-brand-blue">
                                <i data-lucide="file-plus-2" class="h-4 w-4 shrink-0 text-brand-blue"></i>
                                <span>Pengaduan Online</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $antreanUrl }}"
                               class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-surface-blue hover:text-brand-blue">
                                <i data-lucide="calendar-check" class="h-4 w-4 shrink-0 text-brand-green"></i>
                                <span>Reservasi Antrean</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#alur-pelayanan"
                               class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-surface-blue hover:text-brand-blue">
                                <i data-lucide="list-ordered" class="h-4 w-4 shrink-0 text-slate-600"></i>
                                <span>Alur Pelayanan</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Dropdown: Informasi --}}
            <li class="relative" data-dropdown-group>
                <button type="button"
                        data-dropdown-toggle
                        aria-expanded="false"
                        aria-controls="dd-informasi"
                        class="inline-flex items-center gap-1 rounded-lg px-3 py-2 whitespace-nowrap transition hover:bg-surface-blue hover:text-brand-blue">
                    <span>Informasi</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500"></i>
                </button>
                <div id="dd-informasi"
                     data-dropdown-menu
                     class="absolute top-full left-0 hidden w-52 pt-2">
                    <ul class="rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg ring-1 ring-slate-900/5">
                        <li>
                            <a href="{{ route('portal.program') }}"
                               class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-surface-blue hover:text-brand-blue">
                                <i data-lucide="shield-check" class="h-4 w-4 shrink-0 text-brand-green"></i>
                                <span>Program</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('portal.pengumuman') }}"
                               class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-surface-blue hover:text-brand-blue">
                                <i data-lucide="megaphone" class="h-4 w-4 shrink-0 text-brand-blue"></i>
                                <span>Pengumuman</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#faq"
                               class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 transition hover:bg-surface-blue hover:text-brand-blue">
                                <i data-lucide="help-circle" class="h-4 w-4 shrink-0 text-slate-600"></i>
                                <span>FAQ</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li>
                <a href="{{ route('home') }}#galeri"
                   class="inline-flex items-center rounded-lg px-3 py-2 whitespace-nowrap transition hover:bg-surface-blue hover:text-brand-blue">
                    Galeri
                </a>
            </li>

            <li>
                <a href="{{ route('portal.kontak') }}"
                   class="inline-flex items-center rounded-lg px-3 py-2 whitespace-nowrap transition hover:bg-surface-blue hover:text-brand-blue">
                    Kontak
                </a>
            </li>
        </ul>

        {{-- Tombol Aksi Kanan Desktop --}}
        <div class="hidden shrink-0 items-center gap-2.5 lg:flex">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-brand-blue px-4 py-2.5 text-sm font-semibold whitespace-nowrap text-white transition hover:bg-brand-blue-hover">
                    <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                    <span>Dashboard</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold whitespace-nowrap text-slate-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="rounded-xl px-4 py-2 text-sm font-semibold whitespace-nowrap text-brand-blue transition hover:bg-surface-blue">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-xl bg-brand-green px-5 py-2.5 text-sm font-semibold whitespace-nowrap text-white shadow-xs transition hover:bg-brand-green-dark">
                    Daftar
                </a>
            @endauth
        </div>

        {{-- Toggle Ponsel --}}
        <button type="button"
                id="menu-toggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="menu-mobile"
                class="rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden">
            <i data-lucide="menu" class="h-6 w-6"></i>
        </button>
    </nav>

    {{-- Menu Akordeon Ponsel --}}
    <div id="menu-mobile" class="hidden border-t border-slate-200 bg-white lg:hidden">
        <div class="space-y-1 px-4 py-3 text-sm font-medium text-slate-700 sm:px-6">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-100">Beranda</a>

            <div>
                <button type="button"
                        data-mobile-accordion
                        aria-expanded="false"
                        aria-controls="mob-tentang"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left hover:bg-slate-100">
                    <span>Tentang</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500"></i>
                </button>
                <ul id="mob-tentang" class="mt-1 hidden space-y-1 border-l-2 border-slate-200 pl-4 ml-3">
                    <li><a href="{{ route('portal.tentang') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-50">Profil Kantor</a></li>
                    <li><a href="{{ route('home') }}#lokasi" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-50">Lokasi</a></li>
                </ul>
            </div>

            <div>
                <button type="button"
                        data-mobile-accordion
                        aria-expanded="false"
                        aria-controls="mob-layanan"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left hover:bg-slate-100">
                    <span>Layanan</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500"></i>
                </button>
                <ul id="mob-layanan" class="mt-1 hidden space-y-1 border-l-2 border-slate-200 pl-4 ml-3">
                    <li><a href="{{ $pengaduanUrl }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-50">Pengaduan Online</a></li>
                    <li><a href="{{ $antreanUrl }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-50">Reservasi Antrean</a></li>
                    <li><a href="{{ route('home') }}#alur-pelayanan" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-50">Alur Pelayanan</a></li>
                </ul>
            </div>

            <div>
                <button type="button"
                        data-mobile-accordion
                        aria-expanded="false"
                        aria-controls="mob-informasi"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left hover:bg-slate-100">
                    <span>Informasi</span>
                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500"></i>
                </button>
                <ul id="mob-informasi" class="mt-1 hidden space-y-1 border-l-2 border-slate-200 pl-4 ml-3">
                    <li><a href="{{ route('portal.program') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-50">Program</a></li>
                    <li><a href="{{ route('portal.pengumuman') }}" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-50">Pengumuman</a></li>
                    <li><a href="{{ route('home') }}#faq" class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-slate-50">FAQ</a></li>
                </ul>
            </div>

            <a href="{{ route('home') }}#galeri" class="block rounded-lg px-3 py-2 hover:bg-slate-100">Galeri</a>
            <a href="{{ route('portal.kontak') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-100">Kontak</a>
        </div>

        <div class="flex gap-2 border-t border-slate-100 px-4 py-3 sm:px-6">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="flex-1 rounded-xl bg-brand-blue px-4 py-2 text-center text-sm font-semibold text-white">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-center text-sm font-semibold text-red-700">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="flex-1 rounded-xl border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-brand-blue">Masuk</a>
                <a href="{{ route('register') }}"
                   class="flex-1 rounded-xl bg-brand-green px-4 py-2 text-center text-sm font-semibold text-white">Daftar</a>
            @endauth
        </div>
    </div>
</header>
