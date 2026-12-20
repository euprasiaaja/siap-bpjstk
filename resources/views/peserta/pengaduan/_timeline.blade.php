<ol class="relative space-y-5 border-l-2 border-slate-200 pl-6">
    @foreach ($riwayat as $r)
        <li class="relative">
            <span class="absolute -left-[31px] top-1 h-3 w-3 rounded-full {{ $loop->last ? 'bg-primary-700 ring-4 ring-primary-100' : 'bg-slate-300' }}"></span>
            <p class="text-sm font-semibold text-slate-800">
                {{ \App\Models\Pengaduan::STATUS[$r->status_baru] ?? $r->status_baru }}
            </p>
            @if ($r->keterangan)
                <p class="text-sm text-slate-500">{{ $r->keterangan }}</p>
            @endif
            <p class="mt-0.5 text-xs text-slate-400">{{ $r->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
        </li>
    @endforeach
</ol>