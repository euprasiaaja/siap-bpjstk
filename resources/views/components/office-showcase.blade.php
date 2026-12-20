@props([
    'judulSection' => 'Kantor Pelayanan Cabang Medan Kota',
    'subjudulRuang' => 'Area ruang tunggu peserta dan loket pelayanan terpadu.',
])

@php
    $kantor = config('siap.kantor');
@endphp

<section {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-5 shadow-sm']) }}>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="font-bold text-primary-900">{{ $judulSection }}</h2>
            <p class="text-xs text-slate-500">{{ $kantor['alamat'] }}</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700">
            <i data-lucide="building-2" class="h-3.5 w-3.5"></i> Medan Kota
        </span>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
            <div class="aspect-[16/9] overflow-hidden">
                <img src="{{ asset(config('siap.aset.gedung')) }}"
                     alt="Gedung {{ $kantor['nama'] }}"
                     class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
            </div>
            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-primary-900/90 via-primary-900/60 to-transparent p-4 text-white">
                <p class="text-sm font-bold">Gedung Kantor Cabang Medan Kota</p>
                <p class="text-xs text-blue-100">Tampak depan gedung pelayanan peserta</p>
            </div>
        </div>

        <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
            <div class="aspect-[16/9] overflow-hidden">
                <img src="{{ asset(config('siap.aset.ruang_pelayanan')) }}"
                     alt="Ruang Pelayanan {{ $kantor['nama'] }}"
                     class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
            </div>
            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-primary-900/90 via-primary-900/60 to-transparent p-4 text-white">
                <p class="text-sm font-bold">Ruang Pelayanan &amp; Ruang Tunggu</p>
                <p class="text-xs text-blue-100">{{ $subjudulRuang }}</p>
            </div>
        </div>
    </div>
</section>
