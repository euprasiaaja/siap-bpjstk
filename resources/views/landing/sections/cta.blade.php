<section class="bg-surface-muted py-14 sm:py-16">
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
        <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-brand-blue to-brand-green p-8 text-white shadow-lg sm:p-10 lg:flex lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <h2 class="font-heading text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Siap Mengakses Layanan Online?
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-sky-50 sm:text-base">
                    Daftar atau masuk ke akun peserta SIAP BPJSTK untuk mengajukan pengaduan serta melakukan reservasi antrean kunjungan secara terjadwal.
                </p>
            </div>

            <div class="mt-6 flex flex-wrap gap-3 lg:mt-0 lg:shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-brand-blue shadow-xs transition hover:bg-sky-50">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        <span>Buka Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-bold text-brand-blue shadow-xs transition hover:bg-sky-50">
                        <i data-lucide="user-plus" class="h-4 w-4"></i>
                        <span>Daftar Sekarang</span>
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-white/50 bg-white/10 px-6 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                        <i data-lucide="log-in" class="h-4 w-4"></i>
                        <span>Masuk Akun</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>
