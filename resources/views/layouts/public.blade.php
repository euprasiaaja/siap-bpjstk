<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') — {{ $kantor['aplikasi'] ?? 'SIAP BPJSTK' }}</title>
    <meta name="description" content="{{ $kantor['subjudul_aplikasi'] ?? 'Portal Informasi, Antrean, dan Pengaduan BPJS Ketenagakerjaan Cabang Medan Kota' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-white font-sans text-slate-800 antialiased">
    {{-- Tautan Lewati ke Konten untuk navigasi keyboard & pembaca layar --}}
    <a href="#konten-utama"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-brand-blue focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg">
        Lewati ke konten
    </a>

    {{-- Sticky Navbar lebar penuh --}}
    <x-public-navbar :kantor="$kantor ?? []" :logo="$logo ?? null" />

    {{-- Konten Utama --}}
    <main id="konten-utama" tabindex="-1" class="outline-none">
        @if (session('status'))
            <div role="status" class="border-b border-emerald-200 bg-emerald-50 text-emerald-900">
                <div class="flex w-full items-center justify-between gap-3 px-4 py-3 text-sm font-medium sm:px-6 lg:px-10 xl:px-14">
                    <span class="inline-flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-brand-green"></i>
                        <span>{{ session('status') }}</span>
                    </span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer 4 Kolom --}}
    <x-public-footer :kantor="$kantor ?? []" :portal="$portal ?? []" :logo="$logo ?? null" />

    {{-- Modal Lightbox Galeri (vanilla JS, Esc & klik latar menutup) --}}
    <div id="portal-lightbox"
         role="dialog"
         aria-modal="true"
         aria-labelledby="lightbox-caption"
         class="fixed inset-0 z-[90] hidden items-center justify-center bg-slate-950/85 p-4 backdrop-blur-xs">
        <div id="lightbox-backdrop" class="absolute inset-0"></div>
        <div class="relative z-10 flex w-full max-w-4xl flex-col overflow-hidden rounded-2xl bg-slate-900 shadow-2xl ring-1 ring-white/15">
            <div class="flex items-center justify-between border-b border-white/10 px-4 py-3 text-white">
                <span id="lightbox-counter" class="text-xs font-medium text-slate-300"></span>
                <button type="button" id="lightbox-close" aria-label="Tutup tampilan foto"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/20">
                    <span>Tutup</span>
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <div class="relative flex items-center justify-center bg-black/40 p-3 sm:p-5">
                <button type="button" id="lightbox-prev" aria-label="Foto sebelumnya"
                        class="absolute left-3 z-10 rounded-full bg-slate-900/80 p-2.5 text-white ring-1 ring-white/20 transition hover:bg-brand-blue">
                    <i data-lucide="chevron-left" class="h-5 w-5"></i>
                </button>
                <img id="lightbox-img" src="" alt="" class="max-h-[70vh] w-auto rounded-lg object-contain">
                <button type="button" id="lightbox-next" aria-label="Foto berikutnya"
                        class="absolute right-3 z-10 rounded-full bg-slate-900/80 p-2.5 text-white ring-1 ring-white/20 transition hover:bg-brand-blue">
                    <i data-lucide="chevron-right" class="h-5 w-5"></i>
                </button>
            </div>
            <div class="bg-slate-900 px-5 py-3.5 text-white">
                <p id="lightbox-caption" class="font-heading text-sm font-bold"></p>
                <p id="lightbox-desc" class="mt-0.5 text-xs text-slate-300"></p>
            </div>
        </div>
    </div>

    {{-- 15. Elemen mengambang: Kembali ke atas, Bantuan, Panel Aksesibilitas --}}
    <div class="fixed right-4 bottom-4 z-50 flex flex-col items-end gap-2.5 sm:right-6 sm:bottom-6">
        {{-- Panel Aksesibilitas (tersembunyi secara default) --}}
        <div id="a11y-panel"
             role="region"
             aria-label="Pengaturan Aksesibilitas"
             class="hidden w-72 rounded-2xl border border-slate-200 bg-white p-4 shadow-xl ring-1 ring-slate-900/5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <h2 class="font-heading text-sm font-bold text-slate-900">Aksesibilitas</h2>
                <button type="button" id="a11y-close" aria-label="Tutup panel aksesibilitas"
                        class="rounded-lg p-1 text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <div class="mt-3 space-y-3 text-xs">
                <div>
                    <div class="mb-1.5 flex items-center justify-between font-semibold text-slate-700">
                        <span>Ukuran Teks</span>
                        <span id="a11y-scale-label" class="text-brand-blue">100%</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" id="a11y-text-dec"
                                class="inline-flex items-center justify-center gap-1 rounded-lg border border-slate-200 bg-surface-muted px-2.5 py-2 font-semibold text-slate-800 transition hover:border-brand-blue hover:bg-surface-blue">
                            <i data-lucide="minus" class="h-3.5 w-3.5"></i> Perkecil
                        </button>
                        <button type="button" id="a11y-text-inc"
                                class="inline-flex items-center justify-center gap-1 rounded-lg border border-slate-200 bg-surface-muted px-2.5 py-2 font-semibold text-slate-800 transition hover:border-brand-blue hover:bg-surface-blue">
                            <i data-lucide="plus" class="h-3.5 w-3.5"></i> Perbesar
                        </button>
                    </div>
                </div>

                <button type="button" id="a11y-contrast" aria-pressed="false"
                        class="flex w-full items-center justify-between rounded-lg border border-slate-200 px-3 py-2 text-left font-medium text-slate-800 transition hover:bg-surface-muted">
                    <span>Kontras Tinggi</span>
                    <span data-state-badge class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">Nonaktif</span>
                </button>

                <button type="button" id="a11y-motion" aria-pressed="false"
                        class="flex w-full items-center justify-between rounded-lg border border-slate-200 px-3 py-2 text-left font-medium text-slate-800 transition hover:bg-surface-muted">
                    <span>Hentikan Animasi</span>
                    <span data-state-badge class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">Nonaktif</span>
                </button>

                <button type="button" id="a11y-dyslexic" aria-pressed="false"
                        class="flex w-full items-center justify-between rounded-lg border border-slate-200 px-3 py-2 text-left font-medium text-slate-800 transition hover:bg-surface-muted">
                    <span>Font Ramah Disleksia</span>
                    <span data-state-badge class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">Nonaktif</span>
                </button>

                <button type="button" id="a11y-reset"
                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-slate-100 px-3 py-2 font-semibold text-slate-700 transition hover:bg-slate-200">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i> Reset Pengaturan
                </button>
            </div>
        </div>

        <div class="flex items-center gap-2">
            {{-- Tombol kembali ke atas --}}
            <button type="button" id="btn-kembali-atas" aria-label="Kembali ke atas"
                    class="hidden h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-brand-blue shadow-md transition hover:bg-surface-blue">
                <i data-lucide="arrow-up" class="h-5 w-5"></i>
            </button>

            {{-- Tombol bantuan mengambang (hanya tampil jika telepon atau WhatsApp resmi dikonfirmasi) --}}
            @if (! empty($kantor['whatsapp_href']))
                <a href="{{ $kantor['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer"
                   aria-label="Bantuan melalui WhatsApp"
                   class="inline-flex h-11 items-center gap-2 rounded-full bg-brand-green px-4 text-xs font-semibold text-white shadow-md transition hover:bg-brand-green-dark">
                    <i data-lucide="message-circle" class="h-4 w-4"></i>
                    <span class="hidden sm:inline">Bantuan</span>
                </a>
            @elseif (! empty($kantor['telepon_href']))
                <a href="{{ $kantor['telepon_href'] }}"
                   aria-label="Hubungi telepon kantor {{ $kantor['telepon'] ?? '' }}"
                   class="inline-flex h-11 items-center gap-2 rounded-full bg-brand-green px-4 text-xs font-semibold text-white shadow-md transition hover:bg-brand-green-dark">
                    <i data-lucide="phone-call" class="h-4 w-4"></i>
                    <span class="hidden sm:inline">Bantuan</span>
                </a>
            @endif

            {{-- Tombol toggle panel aksesibilitas --}}
            <button type="button" id="a11y-toggle" aria-expanded="false" aria-controls="a11y-panel"
                    aria-label="Buka pengaturan aksesibilitas"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-brand-blue text-white shadow-md transition hover:bg-brand-blue-hover">
                <i data-lucide="accessibility" class="h-5 w-5"></i>
            </button>
        </div>
    </div>

    <script>
        (function () {
            const root = document.documentElement;

            // --- 1. Menu Ponsel & Akordeon ---
            const menuBtn = document.getElementById('menu-toggle');
            const mobileMenu = document.getElementById('menu-mobile');
            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', function () {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    menuBtn.setAttribute('aria-expanded', String(!isHidden));
                });

                mobileMenu.querySelectorAll('[data-mobile-accordion]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const targetId = btn.getAttribute('aria-controls');
                        const panel = targetId ? document.getElementById(targetId) : null;
                        if (!panel) return;
                        const isHidden = panel.classList.toggle('hidden');
                        btn.setAttribute('aria-expanded', String(!isHidden));
                    });
                });
            }

            // --- 2. Dropdown Navbar Desktop (Hover + Klik + Keyboard Tab/Enter/Esc) ---
            const dropdownGroups = Array.from(document.querySelectorAll('[data-dropdown-group]'));

            function setDropdown(group, open) {
                const trigger = group.querySelector('[data-dropdown-toggle]');
                const menu = group.querySelector('[data-dropdown-menu]');
                if (!trigger || !menu) return;
                trigger.setAttribute('aria-expanded', String(open));
                menu.classList.toggle('hidden', !open);
            }

            function closeAllDropdowns(except) {
                dropdownGroups.forEach(function (group) {
                    if (group !== except) setDropdown(group, false);
                });
            }

            dropdownGroups.forEach(function (group) {
                const trigger = group.querySelector('[data-dropdown-toggle]');
                if (!trigger) return;

                group.addEventListener('mouseenter', function () {
                    if (window.matchMedia('(min-width: 1024px)').matches) {
                        closeAllDropdowns(group);
                        setDropdown(group, true);
                    }
                });

                group.addEventListener('mouseleave', function () {
                    if (window.matchMedia('(min-width: 1024px)').matches) {
                        setDropdown(group, false);
                    }
                });

                trigger.addEventListener('click', function () {
                    const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                    closeAllDropdowns(group);
                    setDropdown(group, !isOpen);
                });

                group.addEventListener('focusout', function (e) {
                    if (!group.contains(e.relatedTarget)) {
                        setDropdown(group, false);
                    }
                });
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('[data-dropdown-group]')) {
                    closeAllDropdowns(null);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                dropdownGroups.forEach(function (group) {
                    const trigger = group.querySelector('[data-dropdown-toggle]');
                    const wasOpen = trigger && trigger.getAttribute('aria-expanded') === 'true';
                    setDropdown(group, false);
                    if (wasOpen && group.contains(document.activeElement)) {
                        trigger.focus();
                    }
                });
            });

            // --- 3. Lightbox Galeri ---
            const lightbox = document.getElementById('portal-lightbox');
            const lbImg = document.getElementById('lightbox-img');
            const lbCaption = document.getElementById('lightbox-caption');
            const lbDesc = document.getElementById('lightbox-desc');
            const lbCounter = document.getElementById('lightbox-counter');
            const lbClose = document.getElementById('lightbox-close');
            const lbBackdrop = document.getElementById('lightbox-backdrop');
            const lbPrev = document.getElementById('lightbox-prev');
            const lbNext = document.getElementById('lightbox-next');
            const galleryItems = Array.from(document.querySelectorAll('.js-gallery-trigger'));
            let currentIdx = 0;
            let lastTrigger = null;

            function showSlide(index) {
                if (!galleryItems.length || !lbImg) return;
                currentIdx = (index + galleryItems.length) % galleryItems.length;
                const item = galleryItems[currentIdx];
                lbImg.src = item.dataset.src || '';
                lbImg.alt = item.dataset.alt || '';
                if (lbCaption) lbCaption.textContent = item.dataset.title || '';
                if (lbDesc) lbDesc.textContent = item.dataset.desc || '';
                if (lbCounter) lbCounter.textContent = (currentIdx + 1) + ' / ' + galleryItems.length;
            }

            function openLightbox(idx, trigger) {
                if (!lightbox || !galleryItems.length) return;
                lastTrigger = trigger || null;
                showSlide(idx);
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                if (lbClose) lbClose.focus();
            }

            function closeLightbox() {
                if (!lightbox || lightbox.classList.contains('hidden')) return;
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                if (lastTrigger) lastTrigger.focus();
            }

            galleryItems.forEach(function (btn, idx) {
                btn.addEventListener('click', function () {
                    openLightbox(idx, btn);
                });
            });

            if (lbClose) lbClose.addEventListener('click', closeLightbox);
            if (lbBackdrop) lbBackdrop.addEventListener('click', closeLightbox);
            if (lbPrev) lbPrev.addEventListener('click', function () { showSlide(currentIdx - 1); });
            if (lbNext) lbNext.addEventListener('click', function () { showSlide(currentIdx + 1); });

            document.addEventListener('keydown', function (e) {
                if (!lightbox || lightbox.classList.contains('hidden')) return;
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft') showSlide(currentIdx - 1);
                if (e.key === 'ArrowRight') showSlide(currentIdx + 1);
            });

            // --- 4. Tombol Kembali ke Atas ---
            const backTopBtn = document.getElementById('btn-kembali-atas');
            if (backTopBtn) {
                function toggleBackTop() {
                    const show = window.scrollY > 360;
                    backTopBtn.classList.toggle('hidden', !show);
                    backTopBtn.classList.toggle('inline-flex', show);
                }
                window.addEventListener('scroll', toggleBackTop, { passive: true });
                toggleBackTop();

                backTopBtn.addEventListener('click', function () {
                    const reduced = root.classList.contains('a11y-reduce-motion') ||
                        window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
                });
            }

            // --- 5. Panel Aksesibilitas (localStorage dengan try/catch) ---
            const STORAGE_KEY = 'siap_a11y_prefs';
            const defaultPrefs = { scale: 100, contrast: false, motion: false, dyslexic: false };
            let prefs = Object.assign({}, defaultPrefs);

            function loadPrefs() {
                try {
                    const raw = window.localStorage.getItem(STORAGE_KEY);
                    if (raw) {
                        const parsed = JSON.parse(raw);
                        if (parsed && typeof parsed === 'object') {
                            prefs.scale = Number(parsed.scale) || 100;
                            prefs.contrast = Boolean(parsed.contrast);
                            prefs.motion = Boolean(parsed.motion);
                            prefs.dyslexic = Boolean(parsed.dyslexic);
                        }
                    }
                } catch (_) {
                    prefs = Object.assign({}, defaultPrefs);
                }
            }

            function savePrefs() {
                try {
                    window.localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
                } catch (_) {}
            }

            const a11yToggle = document.getElementById('a11y-toggle');
            const a11yPanel = document.getElementById('a11y-panel');
            const a11yClose = document.getElementById('a11y-close');
            const scaleLabel = document.getElementById('a11y-scale-label');
            const btnDec = document.getElementById('a11y-text-dec');
            const btnInc = document.getElementById('a11y-text-inc');
            const btnContrast = document.getElementById('a11y-contrast');
            const btnMotion = document.getElementById('a11y-motion');
            const btnDyslexic = document.getElementById('a11y-dyslexic');
            const btnReset = document.getElementById('a11y-reset');

            function updateToggleUI(btn, active) {
                if (!btn) return;
                btn.setAttribute('aria-pressed', String(active));
                const badge = btn.querySelector('[data-state-badge]');
                if (badge) {
                    badge.textContent = active ? 'Aktif' : 'Nonaktif';
                    badge.className = active
                        ? 'rounded bg-brand-blue px-2 py-0.5 text-[11px] font-semibold text-white'
                        : 'rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600';
                }
            }

            function applyPrefs() {
                prefs.scale = Math.min(125, Math.max(85, prefs.scale));
                root.style.fontSize = prefs.scale === 100 ? '' : prefs.scale + '%';
                root.classList.toggle('a11y-high-contrast', prefs.contrast);
                root.classList.toggle('a11y-reduce-motion', prefs.motion);
                root.classList.toggle('a11y-dyslexic', prefs.dyslexic);

                if (scaleLabel) scaleLabel.textContent = prefs.scale + '%';
                updateToggleUI(btnContrast, prefs.contrast);
                updateToggleUI(btnMotion, prefs.motion);
                updateToggleUI(btnDyslexic, prefs.dyslexic);
            }

            loadPrefs();
            applyPrefs();

            function setA11yOpen(open) {
                if (!a11yPanel || !a11yToggle) return;
                a11yPanel.classList.toggle('hidden', !open);
                a11yToggle.setAttribute('aria-expanded', String(open));
            }

            if (a11yToggle && a11yPanel) {
                a11yToggle.addEventListener('click', function () {
                    setA11yOpen(a11yPanel.classList.contains('hidden'));
                });
            }
            if (a11yClose) {
                a11yClose.addEventListener('click', function () {
                    setA11yOpen(false);
                    if (a11yToggle) a11yToggle.focus();
                });
            }
            if (btnDec) {
                btnDec.addEventListener('click', function () {
                    prefs.scale = Math.max(85, prefs.scale - 5);
                    applyPrefs();
                    savePrefs();
                });
            }
            if (btnInc) {
                btnInc.addEventListener('click', function () {
                    prefs.scale = Math.min(125, prefs.scale + 5);
                    applyPrefs();
                    savePrefs();
                });
            }
            if (btnContrast) {
                btnContrast.addEventListener('click', function () {
                    prefs.contrast = !prefs.contrast;
                    applyPrefs();
                    savePrefs();
                });
            }
            if (btnMotion) {
                btnMotion.addEventListener('click', function () {
                    prefs.motion = !prefs.motion;
                    applyPrefs();
                    savePrefs();
                });
            }
            if (btnDyslexic) {
                btnDyslexic.addEventListener('click', function () {
                    prefs.dyslexic = !prefs.dyslexic;
                    applyPrefs();
                    savePrefs();
                });
            }
            if (btnReset) {
                btnReset.addEventListener('click', function () {
                    prefs = Object.assign({}, defaultPrefs);
                    applyPrefs();
                    try {
                        window.localStorage.removeItem(STORAGE_KEY);
                    } catch (_) {}
                });
            }
        })();
    </script>
</body>
</html>
