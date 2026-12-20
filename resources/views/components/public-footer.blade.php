@props([
    'kantor' => [],
    'portal' => [],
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

<footer class="bg-brand-blue-dark text-slate-200">
    <div class="grid w-full gap-10 px-4 py-14 sm:grid-cols-2 sm:px-6 lg:grid-cols-12 lg:px-10 xl:px-14">
        {{-- Kolom 1: Tentang --}}
        <div class="sm:col-span-2 lg:col-span-4">
            <x-logo variant="dark" size="sm" subjudul="Cabang Medan Kota" stacked frameless />
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-sky-100/85">
                Portal Informasi, Antrean Online, dan Pengaduan peserta di
                {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}.
            </p>

            @if (! empty($kantor['media_sosial']) && is_array($kantor['media_sosial']))
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($kantor['media_sosial'] as $medsos)
                        @if (! empty($medsos['url']) && ! empty($medsos['nama']))
                            <a href="{{ $medsos['url'] }}" target="_blank" rel="noopener noreferrer"
                               class="rounded-lg bg-white/10 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-white/20">
                                {{ $medsos['nama'] }}
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kolom 2: Tautan Cepat --}}
        <div class="lg:col-span-2">
            <h3 class="font-heading text-sm font-bold text-white">Tautan Cepat</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a></li>
                <li><a href="{{ route('portal.tentang') }}" class="transition hover:text-white">Tentang Kantor</a></li>
                <li><a href="{{ route('portal.program') }}" class="transition hover:text-white">Program BPJS</a></li>
                <li><a href="{{ route('portal.pengumuman') }}" class="transition hover:text-white">Pengumuman</a></li>
                <li><a href="{{ route('home') }}#galeri" class="transition hover:text-white">Galeri Kantor</a></li>
                <li><a href="{{ route('home') }}#faq" class="transition hover:text-white">FAQ</a></li>
            </ul>
        </div>

        {{-- Kolom 3: Layanan --}}
        <div class="lg:col-span-3">
            <h3 class="font-heading text-sm font-bold text-white">Layanan</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ $antreanUrl }}" class="transition hover:text-white">Reservasi Antrean Online</a></li>
                <li><a href="{{ $pengaduanUrl }}" class="transition hover:text-white">Pengaduan Online</a></li>
                <li><a href="{{ route('home') }}#alur-pelayanan" class="transition hover:text-white">Alur Pelayanan</a></li>
                <li><a href="{{ route('portal.kontak') }}" class="transition hover:text-white">Informasi Kontak</a></li>
                @if (! empty($kantor['situs_resmi']))
                    <li>
                        <a href="{{ $kantor['situs_resmi'] }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 underline decoration-sky-300/60 underline-offset-2 transition hover:text-white">
                            Situs Resmi BPJS Ketenagakerjaan <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Kolom 4: Kontak --}}
        <div class="lg:col-span-3">
            <h3 class="font-heading text-sm font-bold text-white">Kontak</h3>
            @if (! empty($kantor['nama']))
                <p class="mt-4 text-sm font-semibold text-white">{{ $kantor['nama'] }}</p>
            @endif
            @if (! empty($kantor['alamat']))
                <p class="mt-1.5 text-sm leading-relaxed text-sky-100/85">{{ $kantor['alamat'] }}</p>
            @endif
            @if (! empty($kantor['jam_operasional_ringkas']))
                <p class="mt-2.5 text-xs text-sky-100/85">{{ $kantor['jam_operasional_ringkas'] }}</p>
            @endif
            @if (! empty($kantor['telepon']))
                <p class="mt-2 text-sm">
                    @if (! empty($kantor['telepon_href']))
                        <a href="{{ $kantor['telepon_href'] }}" class="inline-flex items-center gap-1.5 text-sky-100 transition hover:text-white">
                            <i data-lucide="phone" class="h-3.5 w-3.5 text-emerald-400"></i>
                            <span>{{ $kantor['telepon'] }}</span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-sky-100">
                            <i data-lucide="phone" class="h-3.5 w-3.5 text-emerald-400"></i>
                            <span>{{ $kantor['telepon'] }}</span>
                        </span>
                    @endif
                </p>
            @endif
            @if (! empty($kantor['email']))
                <p class="mt-1.5 text-sm">
                    <a href="mailto:{{ $kantor['email'] }}" class="inline-flex items-center gap-1.5 text-sky-100 transition hover:text-white">
                        <i data-lucide="mail" class="h-3.5 w-3.5 text-emerald-400"></i>
                        <span>{{ $kantor['email'] }}</span>
                    </a>
                </p>
            @endif
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="flex w-full items-center justify-between px-4 py-5 text-xs text-sky-100/80 sm:px-6 lg:px-10 xl:px-14">
            <p>&copy; {{ now()->year }} {{ $kantor['aplikasi'] ?? 'SIAP BPJSTK' }} · {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}.</p>
        </div>
    </div>
</footer>
