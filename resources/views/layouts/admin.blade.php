<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Admin {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@php
    $pengaduanBaruCount = \App\Models\Pengaduan::whereIn('status', ['baru', 'menunggu_verifikasi'])->count();

    $menu = [
        ['route' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['route' => 'admin.peserta.index', 'icon' => 'users', 'label' => 'Data Peserta', 'active' => request()->routeIs('admin.peserta.*')],
        ['route' => 'admin.pegawai.index', 'icon' => 'user-cog', 'label' => 'Data Pegawai', 'active' => request()->routeIs('admin.pegawai.*')],
        ['route' => 'admin.loket.index', 'icon' => 'monitor-check', 'label' => 'Loket Pelayanan', 'active' => request()->routeIs('admin.loket.*')],
        ['route' => 'admin.kategori.index', 'icon' => 'tags', 'label' => 'Kategori Pengaduan', 'active' => request()->routeIs('admin.kategori.*')],
        [
            'route' => 'admin.pengaduan.index',
            'icon' => 'message-square-warning',
            'label' => 'Data Pengaduan',
            'active' => request()->routeIs('admin.pengaduan.*'),
            'badge' => $pengaduanBaruCount,
            'badgeClass' => 'bg-warning text-slate-900',
        ],
        ['route' => 'admin.layanan.index', 'icon' => 'layers', 'label' => 'Jenis Layanan', 'active' => request()->routeIs('admin.layanan.*')],
        ['route' => 'admin.jadwal.index', 'icon' => 'calendar-clock', 'label' => 'Jadwal dan Kuota', 'active' => request()->routeIs('admin.jadwal.*')],
        ['route' => 'admin.antrean.index', 'icon' => 'ticket', 'label' => 'Data Antrean', 'active' => request()->routeIs('admin.antrean.*')],
        ['route' => 'admin.laporan.index', 'icon' => 'file-bar-chart', 'label' => 'Laporan', 'active' => request()->routeIs('admin.laporan.*')],
        ['route' => 'admin.aktivitas.index', 'icon' => 'activity', 'label' => 'Aktivitas Pengguna', 'active' => request()->routeIs('admin.aktivitas.*')],
        ['route' => 'admin.pengaturan.index', 'icon' => 'settings', 'label' => 'Pengaturan', 'active' => request()->routeIs('admin.pengaturan.*')],
    ];
@endphp

<div class="flex min-h-screen">
    <x-dashboard-sidebar panelLabel="Panel Admin · Medan Kota" :menu="$menu" />

    <div class="flex min-w-0 flex-1 flex-col">
        <x-dashboard-header
            contextText="Cabang Medan Kota · Administrasi Sistem"
            notifIndexRoute="admin.notifikasi.index"
            notifReadRoute="admin.notifikasi.baca"
            notifReadAllRoute="admin.notifikasi.baca-semua"
            roleSubtitle="Administrator"
            avatarBg="bg-primary-900"
        />

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold">Terdapat kesalahan pada input:</p>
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
