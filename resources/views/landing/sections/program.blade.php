@if (! empty($program))
    <section id="program" class="bg-surface-white py-14 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        Program BPJS Ketenagakerjaan
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 sm:text-base">
                        Informasi program jaminan sosial ketenagakerjaan sesuai sumber resmi.
                    </p>
                </div>
                @if (! empty($kantor['situs_resmi']))
                    <a href="{{ $kantor['situs_resmi'] }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-blue hover:underline">
                        <span>Selengkapnya di Situs Resmi</span>
                        <i data-lucide="external-link" class="h-4 w-4"></i>
                    </a>
                @endif
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($program as $item)
                    <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:border-brand-blue/50 hover:shadow-md">
                        <div>
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-surface-green text-brand-green">
                                <i data-lucide="{{ $item['ikon'] ?? 'shield-check' }}" class="h-5 w-5"></i>
                            </span>
                            <h3 class="font-heading mt-4 text-lg font-bold text-slate-900">{{ $item['nama'] }}</h3>
                            @if (! empty($item['deskripsi']))
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['deskripsi'] }}</p>
                            @endif
                        </div>

                        @if (! empty($item['url']))
                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
                               class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-blue hover:underline">
                                <span>Lihat di situs resmi</span>
                                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
