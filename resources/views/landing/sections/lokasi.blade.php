<section id="lokasi" class="border-t border-slate-200/80 bg-surface-muted py-16 sm:py-20">
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Kolom Kiri: Kartu Informasi Kantor --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 lg:col-span-5">
                <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Lokasi dan Informasi Kantor
                </h2>
                <p class="mt-2 text-sm text-slate-600">
                    Kunjungi kantor cabang pada jam pelayanan atau gunakan petunjuk arah resmi.
                </p>

                <dl class="mt-6 space-y-4 text-sm">
                    @if (! empty($kantor['nama']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Nama Kantor</dt>
                            <dd class="font-heading mt-1 font-bold text-slate-900">{{ $kantor['nama'] }}</dd>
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
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Jam Operasional</dt>
                            <dd class="mt-1 text-slate-700">{{ $kantor['jam_operasional_ringkas'] }}</dd>
                        </div>
                    @endif

                    @if (! empty($kantor['telepon']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Telepon Kantor</dt>
                            <dd class="mt-1">
                                @if (! empty($kantor['telepon_href']))
                                    <a href="{{ $kantor['telepon_href'] }}"
                                       class="inline-flex items-center gap-1.5 font-semibold text-brand-blue hover:underline">
                                        <i data-lucide="phone" class="h-4 w-4 text-brand-green"></i>
                                        <span>{{ $kantor['telepon'] }}</span>
                                    </a>
                                @else
                                    <span class="text-slate-700">{{ $kantor['telepon'] }}</span>
                                @endif
                            </dd>
                        </div>
                    @endif

                    @if (! empty($kantor['email']))
                        <div>
                            <dt class="text-xs font-bold tracking-wide text-slate-500 uppercase">Email</dt>
                            <dd class="mt-1">
                                <a href="mailto:{{ $kantor['email'] }}"
                                   class="inline-flex items-center gap-1.5 font-semibold text-brand-blue hover:underline">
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
                </dl>

                @if (! empty($kantor['maps_link']) || ! empty($kantor['maps_directions_url']))
                    <div class="mt-7 flex flex-wrap gap-3">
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
                @endif
            </div>

            {{-- Kolom Kanan: Peta Embed (Lazy) atau Kartu Pengganti Tanpa API Key --}}
            <div class="flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xs lg:col-span-7">
                @if (! empty($kantor['maps_embed_url']))
                    <iframe src="{{ $kantor['maps_embed_url'] }}"
                            title="Peta lokasi {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            class="h-80 w-full flex-1 border-0 sm:h-96 lg:min-h-[26rem]"></iframe>
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-3.5 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                            <i data-lucide="map-pin" class="h-4 w-4 shrink-0 text-brand-blue"></i>
                            <span>{{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}</span>
                        </span>
                        @if (! empty($kantor['maps_link']))
                            <a href="{{ $kantor['maps_link'] }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 font-semibold text-brand-blue hover:underline">
                                <span>Buka Peta Lebih Besar</span>
                                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        @endif
                    </div>
                @else
                    <div class="flex h-full min-h-[22rem] flex-col items-center justify-center bg-gradient-to-br from-surface-blue via-white to-surface-green p-8 text-center">
                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-blue text-white shadow-md">
                            <i data-lucide="map-pinned" class="h-8 w-8"></i>
                        </span>
                        <h3 class="font-heading mt-5 text-lg font-bold text-slate-900">
                            {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}
                        </h3>
                        @if (! empty($kantor['alamat']))
                            <p class="mt-2 max-w-md text-sm leading-relaxed text-slate-600">
                                {{ $kantor['alamat'] }}
                            </p>
                        @endif
                        <p class="mt-3 text-xs text-slate-500">
                            Peta interaktif eksternal tidak disematkan secara otomatis. Silakan buka peta melalui Google Maps pada tautan resmi.
                        </p>
                        @if (! empty($kantor['maps_link']))
                            <a href="{{ $kantor['maps_link'] }}" target="_blank" rel="noopener noreferrer"
                               class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-green px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-brand-green-dark">
                                <i data-lucide="external-link" class="h-4 w-4"></i>
                                <span>Lihat Lokasi di Google Maps</span>
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
