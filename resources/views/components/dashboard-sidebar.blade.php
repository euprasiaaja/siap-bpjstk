@props([
    'panelLabel' => 'Panel Pengguna',
    'menu' => [],
])

<div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/50 lg:hidden print:hidden"></div>

<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex h-screen w-64 shrink-0 -translate-x-full flex-col bg-primary-900 text-slate-200 transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 print:hidden">
    <div class="shrink-0 border-b border-white/10 px-4 py-4">
        <a href="{{ route('dashboard') }}" class="block">
            <x-logo variant="dark" size="sm" :subjudul="$panelLabel" stacked />
        </a>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        @foreach ($menu as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
                      {{ $item['active'] ? 'bg-white/15 text-white shadow-xs' : 'text-slate-200 hover:bg-white/10' }}">
                <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0"></i>
                <span class="flex-1 truncate">{{ $item['label'] }}</span>
                @if (! empty($item['badge']) && $item['badge'] > 0)
                    <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ $item['badgeClass'] ?? 'bg-danger text-white' }}">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/10 p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10">
                <i data-lucide="log-out" class="h-4 w-4"></i> Keluar
            </button>
        </form>
    </div>
</aside>
