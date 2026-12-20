@props(['label', 'value', 'icon' => 'bar-chart-3'])

<div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <i data-lucide="{{ $icon }}" class="h-5 w-5 text-primary-500"></i>
    </div>
    <p class="mt-2 text-3xl font-bold text-primary-900">{{ $value }}</p>
</div>