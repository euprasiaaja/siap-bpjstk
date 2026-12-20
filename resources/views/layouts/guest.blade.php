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
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('home') }}" class="mb-6">
            <x-logo size="md" subjudul="Cabang Medan Kota" />
        </a>

        <div class="w-full @yield('width', 'max-w-md') rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @if (session('status'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </div>

        <p class="mt-6 max-w-md text-center text-xs leading-relaxed text-slate-400">
            SIAP BPJSTK merupakan aplikasi pendukung layanan yang dikembangkan untuk kebutuhan proyek Kerja Praktik
            di BPJS Ketenagakerjaan Cabang Medan Kota, bukan pengganti sistem resmi BPJS Ketenagakerjaan.
        </p>
    </div>
</body>
</html>
