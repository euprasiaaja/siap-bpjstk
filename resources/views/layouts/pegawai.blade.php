<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Pegawai {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@php
    $pegawaiNav = auth()->user()->pegawai?->loadMissing('loket.jenisLayanan');
    $tugasAktifCount = $pegawaiNav
        ? $pegawaiNav->pengaduanDitugaskan()->whereIn('status', ['diproses', 'menunggu_peserta'])->count()
        : 0;

    $menu = [
        ['route' => 'pegawai.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard', 'active' => request()->routeIs('pegawai.dashboard')],
        [
            'route' => 'pegawai.pengaduan.index',
            'icon' => 'inbox',
            'label' => 'Pengaduan Ditugaskan',
            'active' => request()->routeIs('pegawai.pengaduan.index', 'pegawai.pengaduan.show'),
            'badge' => $tugasAktifCount,
            'badgeClass' => 'bg-warning text-slate-900',
        ],
        ['route' => 'pegawai.pengaduan.create', 'icon' => 'file-plus-2', 'label' => 'Input Pengaduan Langsung', 'active' => request()->routeIs('pegawai.pengaduan.create')],
        ['route' => 'pegawai.antrean.validasi', 'icon' => 'qr-code', 'label' => 'Validasi Antrean', 'active' => request()->routeIs('pegawai.antrean.validasi')],
        ['route' => 'pegawai.antrean.create', 'icon' => 'ticket-plus', 'label' => 'Input Antrean Langsung', 'active' => request()->routeIs('pegawai.antrean.create')],
        ['route' => 'pegawai.antrean.index', 'icon' => 'megaphone', 'label' => 'Pemanggilan Antrean', 'active' => request()->routeIs('pegawai.antrean.index')],
        ['route' => 'pegawai.riwayat.index', 'icon' => 'history', 'label' => 'Riwayat Pelayanan', 'active' => request()->routeIs('pegawai.riwayat.*')],
        ['route' => 'pegawai.profil.edit', 'icon' => 'user-round', 'label' => 'Profil', 'active' => request()->routeIs('pegawai.profil.*')],
    ];

    $konteksLoket = ($pegawaiNav?->loket && $pegawaiNav->loket->is_active)
        ? $pegawaiNav->loket->nama.' · Layanan: '.($pegawaiNav->loket->jenisLayanan->pluck('kode')->implode(', ') ?: 'Belum diatur')
        : 'Belum ditempatkan pada loket aktif';
@endphp

<div class="flex min-h-screen">
    <x-dashboard-sidebar :panelLabel="$pegawaiNav?->loket?->nama ?? 'Panel Pegawai'" :menu="$menu" />

    <div class="flex min-w-0 flex-1 flex-col">
        <x-dashboard-header
            :contextText="$konteksLoket"
            notifIndexRoute="pegawai.notifikasi.index"
            notifReadRoute="pegawai.notifikasi.baca"
            notifReadAllRoute="pegawai.notifikasi.baca-semua"
            profilRoute="pegawai.profil.edit"
            :roleSubtitle="$pegawaiNav?->jabatan ?? 'Pegawai'"
            avatarBg="bg-primary-700"
        />

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold">Periksa kembali input Anda:</p>
                    <ul class="mt-1 list-inside list-disc text-xs">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    (function () {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggle = document.getElementById('sidebar-toggle');

        function bukaTutup(buka) {
            sidebar.classList.toggle('-translate-x-full', !buka);
            overlay.classList.toggle('hidden', !buka);
        }
        toggle?.addEventListener('click', () => bukaTutup(sidebar.classList.contains('-translate-x-full')));
        overlay?.addEventListener('click', () => bukaTutup(false));

        const notifBtn = document.getElementById('notif-toggle');
        const notifMenu = document.getElementById('notif-menu');
        notifBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            const tersembunyi = notifMenu.classList.toggle('hidden');
            notifBtn.setAttribute('aria-expanded', tersembunyi ? 'false' : 'true');
        });
        document.addEventListener('click', (e) => {
            if (notifMenu && !notifMenu.contains(e.target)) notifMenu.classList.add('hidden');
        });
    })();
</script>
</body>
</html>
