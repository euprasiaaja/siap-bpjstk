@extends('layouts.pegawai')

@section('title', 'Notifikasi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Notifikasi Pegawai</h1>
            <p class="mt-1 text-sm text-slate-500">Pemberitahuan penugasan pengaduan dan balasan peserta.</p>
        </div>

        @if ($notifikasi->contains(fn ($n) => is_null($n->dibaca_at)))
            <form method="POST" action="{{ route('pegawai.notifikasi.baca-semua') }}">
                @csrf
                <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-100">
                    Tandai semua dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        @forelse ($notifikasi as $n)
            <a href="{{ route('pegawai.notifikasi.baca', $n->id) }}"
               class="flex gap-3 border-b border-slate-100 px-5 py-4 last:border-0 hover:bg-slate-50 {{ $n->dibaca_at ? '' : 'bg-primary-50/50' }}">
                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-600">
                    <i data-lucide="{{ $n->tipe === 'pengaduan' ? 'message-square-warning' : ($n->tipe === 'antrean' ? 'ticket' : 'bell') }}" class="h-4 w-4"></i>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $n->judul }}
                        @unless ($n->dibaca_at)
                            <span class="ml-1 inline-block h-2 w-2 rounded-full bg-primary-500 align-middle"></span>
                        @endunless
                    </p>
                    <p class="text-sm text-slate-500">{{ $n->pesan }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $n->created_at->diffForHumans() }}</p>
                </div>
            </a>
        @empty
            <div class="px-5 py-12 text-center text-sm text-slate-400">Belum ada notifikasi.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $notifikasi->links() }}</div>
@endsection
