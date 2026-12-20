@if (! empty($pengumuman))
    <section id="pengumuman" class="bg-surface-white py-14 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        Pengumuman Layanan
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 sm:text-base">
                        Pemberitahuan dan informasi terbaru seputar operasional kantor cabang.
                    </p>
                </div>
                <a href="{{ route('portal.pengumuman') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-blue hover:underline">
                    <span>Lihat Semua Pengumuman</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
                @foreach ($pengumuman as $item)
                    <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div>
                            @if (! empty($item['tanggal']))
                                <p class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-green">
                                    <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                                    <span>{{ $item['tanggal'] }}</span>
                                </p>
                            @endif
                            <h3 class="font-heading mt-2.5 text-base font-bold text-slate-900">
                                {{ $item['judul'] }}
                            </h3>
                            @if (! empty($item['ringkasan']))
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                    {{ $item['ringkasan'] }}
                                </p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
