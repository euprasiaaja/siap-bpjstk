<section aria-label="Statistik Layanan" class="border-y border-slate-200/80 bg-surface-muted py-10 sm:py-12">
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-surface-blue text-brand-blue">
                    <i data-lucide="layers" class="h-6 w-6"></i>
                </span>
                <div>
                    <p class="font-heading text-2xl font-extrabold text-slate-900 sm:text-3xl">
                        {{ number_format($statistik['layanan_aktif'] ?? 0) }}
                    </p>
                    <p class="text-sm font-medium text-slate-600">Jenis Layanan Aktif</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-surface-green text-brand-green">
                    <i data-lucide="calendar-clock" class="h-6 w-6"></i>
                </span>
                <div>
                    <p class="font-heading text-2xl font-extrabold text-slate-900 sm:text-3xl">
                        {{ number_format($statistik['sesi_tersedia_hari_ini'] ?? 0) }}
                    </p>
                    <p class="text-sm font-medium text-slate-600">Sesi Antrean Tersedia Hari Ini</p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-surface-blue text-brand-blue">
                    <i data-lucide="check-circle-2" class="h-6 w-6"></i>
                </span>
                <div>
                    <p class="font-heading text-2xl font-extrabold text-slate-900 sm:text-3xl">
                        {{ number_format($statistik['pengaduan_selesai'] ?? 0) }}
                    </p>
                    <p class="text-sm font-medium text-slate-600">Total Pengaduan Selesai</p>
                </div>
            </div>
        </div>
    </div>
</section>
