@php
    $antreanHref = auth()->user()?->isPeserta()
        ? route('peserta.antrean.create')
        : (auth()->check() ? route('dashboard') : route('login'));

    $pengaduanHref = auth()->user()?->isPeserta()
        ? route('peserta.pengaduan.create')
        : (auth()->check() ? route('dashboard') : route('login'));
@endphp

<section id="beranda" class="relative flex items-center overflow-hidden border-b border-slate-200/70 bg-gradient-to-br from-surface-blue via-surface-white to-surface-green lg:min-h-[calc(100vh-4.125rem)]">
    <div class="grid w-full items-center gap-10 px-4 py-10 sm:px-6 sm:py-14 lg:grid-cols-12 lg:gap-12 lg:px-10 lg:py-16 xl:px-14">
        {{-- Kolom Teks Kiri --}}
        <div class="lg:col-span-6">
            <p class="text-xs font-bold tracking-wider text-brand-green uppercase sm:text-sm">
                {{ $kantor['nama'] ?? 'BPJS Ketenagakerjaan Cabang Medan Kota' }}
            </p>

            <h1 class="font-heading mt-3 text-3xl leading-[1.12] font-extrabold tracking-tight text-slate-900 sm:text-4xl lg:text-5xl xl:text-6xl">
                Selamat Datang di <span class="text-brand-blue">{{ $kantor['aplikasi'] ?? 'SIAP BPJSTK' }}</span>
            </h1>

            <p class="mt-4 max-w-2xl text-base font-semibold text-slate-700 sm:text-lg xl:text-xl">
                {{ $kantor['subjudul_aplikasi'] ?? 'Sistem Informasi Antrean dan Pengaduan BPJS Ketenagakerjaan Cabang Medan Kota.' }}
            </p>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base xl:text-lg">
                Portal layanan digital peserta untuk mengajukan pengaduan, melakukan reservasi antrean kunjungan kantor, serta memperoleh informasi layanan cabang secara mudah dan terstruktur.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3.5">
                <a href="{{ $antreanHref }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-green px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-green-dark sm:text-base">
                    <i data-lucide="calendar-check" class="h-4 w-4"></i>
                    <span>Reservasi Antrean</span>
                </a>
                <a href="{{ $pengaduanHref }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-brand-blue bg-white px-6 py-3.5 text-sm font-semibold text-brand-blue shadow-xs transition hover:bg-surface-blue sm:text-base">
                    <i data-lucide="message-square-plus" class="h-4 w-4"></i>
                    <span>Buat Pengaduan</span>
                </a>
            </div>

            @if (! empty($kantor['alamat']))
                <div class="mt-8 inline-flex items-start gap-2.5 rounded-xl border border-slate-200/90 bg-white/90 px-4 py-3 text-xs text-slate-600 shadow-xs sm:text-sm">
                    <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-brand-blue"></i>
                    <span>{{ $kantor['alamat'] }}</span>
                </div>
            @endif
        </div>

        {{-- Kolom Foto Gedung Kanan (Eager Load, Tanpa Box Cek Tiket Publik) --}}
        <div class="lg:col-span-6">
            <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-2.5 shadow-xl shadow-slate-900/10 sm:p-3">
                @if (! empty($gedungFoto['tersedia']) && ! empty($gedungFoto['url']))
                    <div class="overflow-hidden rounded-2xl bg-slate-100">
                        <img src="{{ $gedungFoto['url'] }}"
                             alt="{{ $gedungFoto['alt'] }}"
                             width="{{ $gedungFoto['width'] }}"
                             height="{{ $gedungFoto['height'] }}"
                             class="h-64 w-full object-cover sm:h-80 lg:h-[26rem] xl:h-[32rem]">
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 px-3 pt-3 pb-1.5 text-xs text-slate-600 sm:text-sm">
                        <span class="font-semibold text-slate-800">{{ $kantor['nama'] ?? 'Kantor Cabang Medan Kota' }}</span>
                        @if (! empty($jamKerja['ada_jadwal']))
                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 font-semibold {{ $jamKerja['sedang_buka'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                <span class="h-2 w-2 rounded-full {{ $jamKerja['sedang_buka'] ? 'bg-brand-green' : 'bg-slate-400' }}"></span>
                                {{ $jamKerja['status_teks'] }} ({{ $jamKerja['waktu_wib_label'] }})
                            </span>
                        @endif
                    </div>
                @else
                    <div class="flex h-64 flex-col items-center justify-center rounded-2xl bg-slate-100 text-slate-500 sm:h-80 lg:h-[26rem] xl:h-[32rem]">
                        <i data-lucide="building-2" class="h-10 w-10 text-slate-400"></i>
                        <p class="mt-2 text-sm font-medium">Foto segera ditambahkan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
