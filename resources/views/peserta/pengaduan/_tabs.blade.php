@php
    $tab = [
        ['peserta.pengaduan.index', 'Daftar Pengaduan', 'list'],
        ['peserta.pengaduan.riwayat', 'Riwayat', 'history'],
        ['peserta.pengaduan.lacak', 'Lacak Tiket', 'search'],
    ];
@endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-1 rounded-lg bg-slate-200/60 p-1">
        @foreach ($tab as [$rute, $label, $ikon])
            <a href="{{ route($rute) }}"
               class="flex items-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium
                      {{ request()->routeIs($rute) ? 'bg-white text-primary-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <i data-lucide="{{ $ikon }}" class="h-4 w-4"></i> {{ $label }}
            </a>
        @endforeach
    </div>

    <a href="{{ route('peserta.pengaduan.create') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
        <i data-lucide="plus" class="h-4 w-4"></i> Ajukan Pengaduan
    </a>
</div>