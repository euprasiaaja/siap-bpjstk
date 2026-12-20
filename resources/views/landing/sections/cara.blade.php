<section id="alur-pelayanan" class="bg-surface-white py-16 sm:py-20">
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
        <div class="max-w-2xl">
            <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Alur Pelayanan Portal
            </h2>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Tahapan ringkas penggunaan layanan pengaduan online dan reservasi antrean kunjungan.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-2">
            {{-- Kolom Pengaduan --}}
            <div class="rounded-3xl border border-slate-200 bg-surface-blue/40 p-6 sm:p-8">
                <div class="flex items-center gap-3 border-b border-slate-200/80 pb-4">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-blue text-white">
                        <i data-lucide="message-square-warning" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <h3 class="font-heading text-lg font-bold text-slate-900">Alur Pengaduan Online</h3>
                        <p class="text-xs text-slate-600">4 langkah pelaporan hingga tanggapan petugas</p>
                    </div>
                </div>

                <ol class="mt-6 space-y-5">
                    @foreach ($alurPengaduan as $idx => $langkah)
                        <li class="flex items-start gap-4">
                            <span class="font-heading inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-blue text-sm font-extrabold text-white">
                                {{ $idx + 1 }}
                            </span>
                            <div>
                                <h4 class="font-heading text-base font-bold text-slate-900">{{ $langkah['judul'] }}</h4>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $langkah['deskripsi'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Kolom Antrean --}}
            <div class="rounded-3xl border border-slate-200 bg-surface-green/50 p-6 sm:p-8">
                <div class="flex items-center gap-3 border-b border-slate-200/80 pb-4">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-green text-white">
                        <i data-lucide="qr-code" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <h3 class="font-heading text-lg font-bold text-slate-900">Alur Reservasi Antrean</h3>
                        <p class="text-xs text-slate-600">4 langkah reservasi hingga validasi di kantor cabang</p>
                    </div>
                </div>

                <ol class="mt-6 space-y-5">
                    @foreach ($alurAntrean as $idx => $langkah)
                        <li class="flex items-start gap-4">
                            <span class="font-heading inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-green text-sm font-extrabold text-white">
                                {{ $idx + 1 }}
                            </span>
                            <div>
                                <h4 class="font-heading text-base font-bold text-slate-900">{{ $langkah['judul'] }}</h4>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $langkah['deskripsi'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>
