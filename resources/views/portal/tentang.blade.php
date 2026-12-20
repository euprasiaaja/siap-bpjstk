@extends('layouts.public')

@section('title', 'Tentang Kantor')

@section('content')
    <section class="border-b border-slate-200 bg-gradient-to-br from-surface-blue via-white to-surface-green py-12 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-brand-blue hover:underline">Beranda</a>
                <span class="mx-2 text-slate-400">/</span>
                <span class="text-slate-900">Tentang Kantor</span>
            </nav>

            <h1 class="font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Profil {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                {{ $kantor['subjudul_aplikasi'] ?? 'Informasi profil kantor cabang, fasilitas pelayanan, serta alamat dan jam operasional layanan peserta.' }}
            </p>
        </div>
    </section>

    <section class="bg-surface-white py-14 sm:py-16">
        <div class="grid w-full gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-10 xl:px-14">
            <div class="space-y-6 lg:col-span-7">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                    <h2 class="font-heading text-xl font-bold text-slate-900">Identitas Kantor Cabang</h2>
                    <dl class="mt-5 space-y-4 text-sm">
                        @if (! empty($kantor['nama']))
                            <div>
                                <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Nama Unit Layanan</dt>
                                <dd class="mt-1 font-semibold text-slate-900">{{ $kantor['nama'] }}</dd>
                            </div>
                        @endif
                        @if (! empty($kantor['alamat']))
                            <div>
                                <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Alamat</dt>
                                <dd class="mt-1 leading-relaxed text-slate-700">{{ $kantor['alamat'] }}</dd>
                            </div>
                        @endif
                        @if (! empty($kantor['jam_operasional_ringkas']))
                            <div>
                                <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Jam Pelayanan</dt>
                                <dd class="mt-1 text-slate-700">{{ $kantor['jam_operasional_ringkas'] }}</dd>
                            </div>
                        @endif
                        @if (! empty($kantor['telepon']))
                            <div>
                                <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Telepon</dt>
                                <dd class="mt-1 text-slate-700">{{ $kantor['telepon'] }}</dd>
                            </div>
                        @endif
                        @if (! empty($kantor['email']))
                            <div>
                                <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Email</dt>
                                <dd class="mt-1 text-slate-700">{{ $kantor['email'] }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                @if (! empty($galeri))
                    <div>
                        <h2 class="font-heading text-xl font-bold text-slate-900">Dokumentasi Fasilitas Kantor</h2>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach ($galeri as $foto)
                                <figure class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                                    <img src="{{ $foto['url'] }}"
                                         alt="{{ $foto['alt'] }}"
                                         width="{{ $foto['width'] }}"
                                         height="{{ $foto['height'] }}"
                                         loading="lazy"
                                         class="h-44 w-full object-cover">
                                    <figcaption class="p-4">
                                        <p class="font-heading text-sm font-bold text-slate-900">{{ $foto['judul'] }}</p>
                                        @if (! empty($foto['deskripsi']))
                                            <p class="mt-1 text-xs text-slate-600">{{ $foto['deskripsi'] }}</p>
                                        @endif
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="space-y-6 lg:col-span-5">
                @if (! empty($gedungFoto['tersedia']) && ! empty($gedungFoto['url']))
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-xs">
                        <img src="{{ $gedungFoto['url'] }}"
                             alt="{{ $gedungFoto['alt'] }}"
                             width="{{ $gedungFoto['width'] }}"
                             height="{{ $gedungFoto['height'] }}"
                             loading="lazy"
                             class="h-64 w-full rounded-xl object-cover">
                    </div>
                @endif

                <div class="rounded-2xl border border-slate-200 bg-surface-muted p-6">
                    <h2 class="font-heading text-lg font-bold text-slate-900">Akses Lokasi</h2>
                    @if (! empty($kantor['alamat']))
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $kantor['alamat'] }}</p>
                    @endif
                    @if (! empty($kantor['maps_embed_url']))
                        <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white">
                            <iframe src="{{ $kantor['maps_embed_url'] }}"
                                    title="Peta lokasi {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}"
                                    loading="lazy"
                                    allowfullscreen
                                    referrerpolicy="no-referrer-when-downgrade"
                                    class="h-60 w-full border-0"></iframe>
                        </div>
                    @endif
                    <div class="mt-5 flex flex-wrap gap-3">
                        @if (! empty($kantor['maps_link']))
                            <a href="{{ $kantor['maps_link'] }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-xl bg-brand-blue px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-blue-hover">
                                <i data-lucide="map" class="h-4 w-4"></i>
                                <span>Buka di Google Maps</span>
                            </a>
                        @endif
                        @if (! empty($kantor['maps_directions_url']))
                            <a href="{{ $kantor['maps_directions_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 transition hover:border-brand-green hover:text-brand-green">
                                <i data-lucide="navigation" class="h-4 w-4"></i>
                                <span>Petunjuk Arah</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
