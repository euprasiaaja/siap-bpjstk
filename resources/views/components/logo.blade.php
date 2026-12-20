@props([
    'variant' => 'light',
    'size' => 'md',
    'subjudul' => 'Cabang Medan Kota',
    'stacked' => false,
    'frameless' => false,
])

@php
    $tinggiImg = match ($size) {
        'sm' => 'h-8',
        'lg' => 'h-12',
        default => 'h-10',
    };

    $judulKelas = $variant === 'dark' ? 'text-white' : 'text-brand-blue';
    $subKelas = $variant === 'dark' ? 'text-sky-200' : 'text-slate-600';

    $bingkaiLogo = 'inline-flex shrink-0 items-center justify-center';

    $logoRelatif = null;
    foreach ([
        config('kantor.aset.logo_utama', 'images/logo.png'),
        config('kantor.aset.logo_cadangan', config('siap.aset.logo', 'images/bpjs-ketenagakerjaan-logo.png')),
    ] as $kandidat) {
        if (is_string($kandidat) && $kandidat !== '' && is_file(public_path($kandidat))) {
            $logoRelatif = $kandidat;
            break;
        }
    }

    $ukuranLogo = $logoRelatif ? @getimagesize(public_path($logoRelatif)) : null;
    $logoWidth = $ukuranLogo[0] ?? 1024;
    $logoHeight = $ukuranLogo[1] ?? 237;
    $logoVersion = $logoRelatif ? @filemtime(public_path($logoRelatif)) : null;
    $logoUrl = $logoRelatif
        ? asset($logoRelatif) . ($logoVersion ? '?v=' . $logoVersion : '')
        : null;
@endphp

<div {{ $attributes->merge(['class' => $stacked ? 'inline-flex flex-col items-start gap-2' : 'inline-flex items-center gap-3']) }}>
    @if ($logoUrl)
        <span class="{{ $bingkaiLogo }}">
            <img src="{{ $logoUrl }}"
                 alt="Logo BPJS Ketenagakerjaan"
                 width="{{ $logoWidth }}"
                 height="{{ $logoHeight }}"
                 class="{{ $tinggiImg }} w-auto object-contain">
        </span>
    @else
        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $variant === 'dark' ? 'bg-white/15 text-emerald-300' : 'bg-surface-blue text-brand-blue' }}">
            <i data-lucide="shield-check" class="h-5 w-5"></i>
        </span>
    @endif

    <div class="min-w-0 leading-tight">
        <span class="font-heading block text-base font-extrabold tracking-tight {{ $judulKelas }}">
            {{ config('kantor.aplikasi', 'SIAP BPJSTK') }}
        </span>
        @if ($subjudul)
            <span class="block truncate text-[11px] font-medium {{ $subKelas }}">{{ $subjudul }}</span>
        @endif
    </div>
</div>
