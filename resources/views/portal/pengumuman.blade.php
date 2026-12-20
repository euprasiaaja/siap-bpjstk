@extends('layouts.public')

@section('title', 'Pengumuman')

@section('content')
    <section class="border-b border-slate-200 bg-gradient-to-br from-surface-blue via-white to-surface-green py-12 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-brand-blue hover:underline">Beranda</a>
                <span class="mx-2 text-slate-400">/</span>
                <span class="text-slate-900">Pengumuman</span>
            </nav>

            <h1 class="font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Pengumuman Kantor Cabang
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                Pemberitahuan dan pengumuman resmi terkait jadwal maupun layanan peserta di {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}.
            </p>
        </div>
    </section>

    <section class="bg-surface-white py-14 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            @if (! empty($pengumuman))
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pengumuman as $item)
                        <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                            <div>
                                @if (! empty($item['tanggal']))
                                    <p class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-green">
                                        <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                                        <span>{{ $item['tanggal'] }}</span>
                                    </p>
                                @endif
                                <h2 class="font-heading mt-2.5 text-lg font-bold text-slate-900">{{ $item['judul'] }}</h2>
                                @if (! empty($item['ringkasan']))
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['ringkasan'] }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl border border-slate-200 bg-surface-muted p-8 text-center sm:p-12">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-blue text-brand-blue">
                        <i data-lucide="megaphone" class="h-7 w-7"></i>
                    </span>
                    <h2 class="font-heading mt-4 text-xl font-bold text-slate-900">
                        Belum Ada Pengumuman
                    </h2>
                    <p class="mx-auto mt-2 max-w-lg text-sm leading-relaxed text-slate-600">
                        Saat ini belum terdapat pengumuman layanan yang dipublikasikan pada portal ini.
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
