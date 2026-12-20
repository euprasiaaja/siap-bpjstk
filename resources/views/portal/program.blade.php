@extends('layouts.public')

@section('title', 'Program BPJS Ketenagakerjaan')

@section('content')
    <section class="border-b border-slate-200 bg-gradient-to-br from-surface-blue via-white to-surface-green py-12 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-brand-blue hover:underline">Beranda</a>
                <span class="mx-2 text-slate-400">/</span>
                <span class="text-slate-900">Program</span>
            </nav>

            <h1 class="font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Program BPJS Ketenagakerjaan
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                Ringkasan program jaminan sosial ketenagakerjaan dan tautan rujukan resmi BPJS Ketenagakerjaan.
            </p>
        </div>
    </section>

    <section class="bg-surface-white py-14 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            @if (! empty($program))
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($program as $item)
                        <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                            <div>
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-surface-green text-brand-green">
                                    <i data-lucide="{{ $item['ikon'] ?? 'shield-check' }}" class="h-5 w-5"></i>
                                </span>
                                <h2 class="font-heading mt-4 text-lg font-bold text-slate-900">{{ $item['nama'] }}</h2>
                                @if (! empty($item['deskripsi']))
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['deskripsi'] }}</p>
                                @endif
                            </div>

                            @if (! empty($item['url']))
                                <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-blue hover:underline">
                                    <span>Pelajari di situs resmi</span>
                                    <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl border border-slate-200 bg-surface-muted p-8 text-center sm:p-12">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-blue text-brand-blue">
                        <i data-lucide="shield-check" class="h-7 w-7"></i>
                    </span>
                    <h2 class="font-heading mt-4 text-xl font-bold text-slate-900">
                        Informasi Program Resmi
                    </h2>
                    <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                        Daftar ringkasan program pada portal ini belum diisi secara lokal. Untuk informasi resmi mengenai manfaat dan ketentuan kepesertaan, silakan merujuk langsung ke situs resmi BPJS Ketenagakerjaan.
                    </p>
                    @if (! empty($kantor['situs_resmi']))
                        <a href="{{ $kantor['situs_resmi'] }}" target="_blank" rel="noopener noreferrer"
                           class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-blue px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-blue-hover">
                            <span>Kunjungi Situs Resmi BPJS Ketenagakerjaan</span>
                            <i data-lucide="external-link" class="h-4 w-4"></i>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
