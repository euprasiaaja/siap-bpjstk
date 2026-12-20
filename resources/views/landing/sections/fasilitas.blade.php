@php
    $jumlahGaleri = count($galeri);
    $gridGaleri = match (true) {
        $jumlahGaleri <= 2 => 'grid-cols-1 gap-6 md:grid-cols-2 lg:gap-8',
        $jumlahGaleri === 3 => 'grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3',
        default => 'grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4',
    };
    $tinggiGambar = $jumlahGaleri <= 2
        ? 'h-64 sm:h-72 lg:h-80 xl:h-[26rem]'
        : 'h-48 xl:h-56';
@endphp

<section id="galeri" class="bg-surface-white py-16 sm:py-20">
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
        <div class="max-w-3xl">
            <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Kantor dan Ruang Pelayanan
            </h2>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Dokumentasi fasilitas fisik dan suasana area pelayanan peserta di {{ $kantor['nama'] ?? 'Kantor Cabang Medan Kota' }}. Klik foto yang tersedia untuk memperbesar tampilan.
            </p>
        </div>

        <div class="mt-8 grid {{ $gridGaleri }}">
            @foreach ($galeri as $foto)
                <figure class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                    @if ($foto['tersedia'] && $foto['url'])
                        <button type="button"
                                class="js-gallery-trigger group relative block w-full overflow-hidden bg-slate-100 text-left focus-visible:outline-none"
                                data-src="{{ $foto['url'] }}"
                                data-alt="{{ $foto['alt'] }}"
                                data-title="{{ $foto['judul'] }}"
                                data-desc="{{ $foto['deskripsi'] }}"
                                aria-label="Perbesar foto {{ $foto['judul'] }}">
                            <img src="{{ $foto['url'] }}"
                                 alt="{{ $foto['alt'] }}"
                                 width="{{ $foto['width'] }}"
                                 height="{{ $foto['height'] }}"
                                 loading="lazy"
                                 class="{{ $tinggiGambar }} w-full object-cover transition duration-300 group-hover:scale-105">
                            <span class="absolute top-3.5 left-3.5 rounded-md bg-slate-900/75 px-3 py-1 text-xs font-semibold text-white">
                                {{ $foto['kategori'] }}
                            </span>
                            <span class="absolute right-3.5 bottom-3.5 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-slate-800 shadow-xs transition group-hover:bg-brand-blue group-hover:text-white">
                                <i data-lucide="zoom-in" class="h-4 w-4"></i>
                            </span>
                        </button>
                    @else
                        <div class="flex {{ $tinggiGambar }} flex-col items-center justify-center bg-slate-100 px-4 text-center text-slate-500">
                            <i data-lucide="image" class="h-8 w-8 text-slate-400"></i>
                            <p class="mt-2 text-xs font-semibold">Foto segera ditambahkan</p>
                        </div>
                    @endif

                    <figcaption class="{{ $jumlahGaleri <= 2 ? 'p-5 sm:p-6' : 'p-4' }}">
                        <h3 class="font-heading {{ $jumlahGaleri <= 2 ? 'text-base sm:text-lg' : 'text-sm' }} font-bold text-slate-900">
                            {{ $foto['judul'] }}
                        </h3>
                        @if (! empty($foto['deskripsi']))
                            <p class="mt-1.5 {{ $jumlahGaleri <= 2 ? 'text-sm' : 'text-xs' }} leading-relaxed text-slate-600">
                                {{ $foto['deskripsi'] }}
                            </p>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
