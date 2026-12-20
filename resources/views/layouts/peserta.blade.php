<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@php
    $belumDibaca = \App\Models\Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_at')->count();

    $menu = [
        [
            'route' => 'peserta.dashboard',
            'icon' => 'layout-dashboard',
            'label' => 'Dashboard',
            'active' => request()->routeIs('peserta.dashboard'),
        ],
        [
            'route' => 'peserta.pengaduan.index',
            'icon' => 'message-square-warning',
            'label' => 'Pengaduan',
            'active' => request()->routeIs('peserta.pengaduan.*'),
        ],
        [
            'route' => 'peserta.antrean.index',
            'icon' => 'ticket',
            'label' => 'Antrean Online',
            'active' => request()->routeIs('peserta.antrean.*'),
        ],
        [
            'route' => 'peserta.notifikasi.index',
            'icon' => 'bell',
            'label' => 'Notifikasi',
            'active' => request()->routeIs('peserta.notifikasi.*'),
            'badge' => $belumDibaca,
            'badgeClass' => 'bg-danger text-white',
        ],
        [
            'route' => 'peserta.profil.edit',
            'icon' => 'user-round',
            'label' => 'Profil',
            'active' => request()->routeIs('peserta.profil.*'),
        ],
    ];
@endphp

<div class="flex min-h-screen">
    <x-dashboard-sidebar panelLabel="Panel Peserta · Medan Kota" :menu="$menu" />

    <div class="flex min-w-0 flex-1 flex-col">
        <x-dashboard-header
            contextText="Cabang Medan Kota · Layanan Peserta"
            notifIndexRoute="peserta.notifikasi.index"
            notifReadRoute="peserta.notifikasi.baca"
            notifReadAllRoute="peserta.notifikasi.baca-semua"
            profilRoute="peserta.profil.edit"
            roleSubtitle="Peserta"
            avatarBg="bg-primary-700"
        />

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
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
