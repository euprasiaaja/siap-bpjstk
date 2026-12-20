<section id="pintasan" class="bg-surface-white py-14 sm:py-16">
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
        <div class="max-w-2xl">
            <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Akses Cepat Layanan Portal
            </h2>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Pilih layanan atau informasi yang Anda butuhkan secara langsung.
            </p>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pintasan as $item)
                <a href="{{ $item['href'] }}"
                   class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-brand-blue/50 hover:shadow-md">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-surface-blue text-brand-blue transition group-hover:bg-brand-blue group-hover:text-white">
                                <i data-lucide="{{ $item['ikon'] }}" class="h-5 w-5"></i>
                            </span>
                            <i data-lucide="arrow-up-right" class="h-4 w-4 text-slate-400 transition group-hover:text-brand-blue"></i>
                        </div>

                        <h3 class="font-heading mt-4 text-base font-bold text-slate-900 group-hover:text-brand-blue">
                            {{ $item['judul'] }}
                        </h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            {{ $item['deskripsi'] }}
                        </p>
                    </div>

                    @if (! empty($item['butuh_akun']))
                        <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-brand-green">
                            <i data-lucide="lock" class="h-3.5 w-3.5"></i> Perlu masuk akun peserta
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
