@extends('layouts.public')

@section('title', 'Kontak Kantor')

@section('content')
    <section class="border-b border-slate-200 bg-gradient-to-br from-surface-blue via-white to-surface-green py-12 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-brand-blue hover:underline">Beranda</a>
                <span class="mx-2 text-slate-400">/</span>
                <span class="text-slate-900">Kontak</span>
            </nav>

            <h1 class="font-heading text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Kontak dan Lokasi Kantor
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                Informasi saluran resmi dan lokasi {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}.
            </p>
        </div>
    </section>

    <section class="bg-surface-white py-14 sm:py-16">
        <div class="grid w-full gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-10 xl:px-14">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 lg:col-span-6">
                <h2 class="font-heading text-xl font-bold text-slate-900">Informasi Kontak Kantor</h2>
                <dl class="mt-6 space-y-5 text-sm">
                    @if (! empty($kantor['nama']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Kantor</dt>
                            <dd class="mt-1 font-semibold text-slate-900">{{ $kantor['nama'] }}</dd>
                        </div>
                    @endif

                    @if (! empty($kantor['alamat']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Alamat</dt>
                            <dd class="mt-1 leading-relaxed text-slate-700">{{ $kantor['alamat'] }}</dd>
                        </div>
                    @endif

                    @if (! empty($kantor['telepon']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Telepon</dt>
                            <dd class="mt-1">
                                @if (! empty($kantor['telepon_href']))
                                    <a href="{{ $kantor['telepon_href'] }}" class="inline-flex items-center gap-1.5 font-semibold text-brand-blue hover:underline">
                                        <i data-lucide="phone" class="h-4 w-4 text-brand-green"></i>
                                        <span>{{ $kantor['telepon'] }}</span>
                                    </a>
                                @else
                                    <span>{{ $kantor['telepon'] }}</span>
                                @endif
                            </dd>
                        </div>
                    @endif

                    @if (! empty($kantor['email']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Email</dt>
                            <dd class="mt-1">
                                <a href="mailto:{{ $kantor['email'] }}" class="inline-flex items-center gap-1.5 font-semibold text-brand-blue hover:underline">
                                    <i data-lucide="mail" class="h-4 w-4 text-brand-blue"></i>
                                    <span>{{ $kantor['email'] }}</span>
                                </a>
                            </dd>
                        </div>
                    @endif

                    @if (! empty($kantor['contact_center']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Contact Center</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $kantor['contact_center'] }}</dd>
                        </div>
                    @endif

                    @if (! empty($kantor['jam_operasional_ringkas']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Jam Operasional</dt>
                            <dd class="mt-1 text-slate-700">{{ $kantor['jam_operasional_ringkas'] }}</dd>
                        </div>
                    @endif
                </dl>

                @if (! empty($kantor['media_sosial']) && is_array($kantor['media_sosial']))
                    <div class="mt-6 border-t border-slate-100 pt-5">
                        <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">Media Sosial Resmi</p>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            @foreach ($kantor['media_sosial'] as $medsos)
                                @if (! empty($medsos['url']) && ! empty($medsos['nama']))
                                    <a href="{{ $medsos['url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-800 hover:border-brand-blue hover:text-brand-blue">
                                        <span>{{ $medsos['nama'] }}</span>
                                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="rounded-3xl border border-slate-200 bg-surface-muted p-6 sm:p-8 lg:col-span-6">
                <h2 class="font-heading text-xl font-bold text-slate-900">Layanan Pengaduan &amp; Antrean Online</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Untuk menyampaikan pengaduan secara resmi atau membuat reservasi antrean kunjungan kantor, silakan masuk menggunakan akun peserta SIAP BPJSTK.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-brand-blue px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-blue-hover">
                            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-brand-blue px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-blue-hover">
                            <i data-lucide="log-in" class="h-4 w-4"></i>
                            <span>Masuk Peserta</span>
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-brand-green px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-green-dark">
                            <i data-lucide="user-plus" class="h-4 w-4"></i>
                            <span>Daftar Akun</span>
                        </a>
                    @endauth

                    @if (! empty($kantor['maps_link']))
                        <a href="{{ $kantor['maps_link'] }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 transition hover:border-brand-blue hover:text-brand-blue">
                            <i data-lucide="map-pin" class="h-4 w-4"></i>
                            <span>Buka di Google Maps</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
