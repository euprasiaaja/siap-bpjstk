@props([
    'contextText' => '',
    'notifIndexRoute' => null,
    'notifReadRoute' => null,
    'notifReadAllRoute' => null,
    'profilRoute' => null,
    'roleSubtitle' => '',
    'avatarBg' => 'bg-primary-700',
])

@php
    $belumDibaca = \App\Models\Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_at')->count();
    $notifTerbaru = \App\Models\Notifikasi::where('user_id', auth()->id())->latest()->take(5)->get();
@endphp

<header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 sm:px-6 print:hidden">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" id="sidebar-toggle" aria-label="Buka menu"
                class="rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden">
            <i data-lucide="menu" class="h-6 w-6"></i>
        </button>

        {{-- Logo tetap terlihat pada tampilan mobile --}}
        <a href="{{ route('dashboard') }}" class="lg:hidden">
            <x-logo size="sm" :subjudul="null" />
        </a>

        @if ($contextText !== '')
            <span class="hidden truncate text-xs font-medium text-slate-500 lg:inline">
                {{ $contextText }}
            </span>
        @endif
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-brand-blue hover:bg-surface-blue hover:text-brand-blue sm:px-3 sm:text-sm">
            <i data-lucide="home" class="h-4 w-4"></i>
            <span class="hidden sm:inline">Beranda</span>
        </a>

        @if ($notifReadRoute)
            <div class="relative">
                <button type="button" id="notif-toggle" aria-label="Notifikasi" aria-expanded="false"
                        class="relative rounded-lg p-2 text-slate-600 hover:bg-slate-100">
                    <i data-lucide="bell" class="h-5 w-5"></i>
                    @if ($belumDibaca > 0)
                        <span class="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-danger px-1 text-[10px] font-bold text-white">
                            {{ $belumDibaca > 9 ? '9+' : $belumDibaca }}
                        </span>
                    @endif
                </button>

                <div id="notif-menu"
                     class="absolute right-0 mt-2 hidden w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                        <span class="text-sm font-semibold">Notifikasi</span>
                        @if ($belumDibaca > 0 && $notifReadAllRoute)
                            <form method="POST" action="{{ route($notifReadAllRoute) }}">
                                @csrf
                                <button type="submit" class="text-xs font-medium text-primary-600 hover:underline">Tandai dibaca</button>
                            </form>
                        @endif
                    </div>

                    @forelse ($notifTerbaru as $n)
                        <a href="{{ route($notifReadRoute, $n->id) }}"
                           class="block border-b border-slate-50 px-4 py-3 text-sm hover:bg-slate-50 {{ $n->dibaca_at ? '' : 'bg-primary-50/50' }}">
                            <p class="font-medium text-slate-800">{{ $n->judul }}</p>
                            <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">{{ $n->pesan }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">{{ $n->created_at->diffForHumans() }}</p>
                        </a>
                    @empty
                        <p class="px-4 py-6 text-center text-sm text-slate-400">Belum ada notifikasi.</p>
                    @endforelse

                    @if ($notifIndexRoute)
                        <a href="{{ route($notifIndexRoute) }}"
                           class="block px-4 py-2.5 text-center text-sm font-semibold text-primary-600 hover:bg-slate-50">
                            Lihat semua
                        </a>
                    @endif
                </div>
            </div>
        @endif

        @if ($profilRoute)
            <a href="{{ route($profilRoute) }}" class="flex items-center gap-2">
        @else
            <div class="flex items-center gap-2">
        @endif
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $avatarBg }} text-sm font-bold text-white">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </span>
            <div class="hidden text-left sm:block">
                <p class="text-sm font-semibold leading-tight text-slate-800">{{ auth()->user()->name }}</p>
                @if ($roleSubtitle !== '')
                    <p class="text-[11px] text-slate-400">{{ $roleSubtitle }}</p>
                @endif
            </div>
        @if ($profilRoute)
            </a>
        @else
            </div>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50/70 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100 sm:px-3 sm:text-sm">
                <i data-lucide="log-out" class="h-4 w-4"></i>
                <span class="hidden sm:inline">Keluar</span>
            </button>
        </form>
    </div>
</header>
