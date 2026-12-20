@extends('layouts.pegawai')

@section('title', 'Pemanggilan Antrean')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Pemanggilan & Pelayanan Antrean</h1>
            <p class="mt-1 text-sm text-slate-500">
                Menampilkan antrean hari ini sesuai tanggung jawab
                <strong>{{ $pegawai->loket?->nama ?? 'Loket belum diatur' }}</strong>.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pegawai.antrean.validasi') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium hover:bg-slate-100">
                <i data-lucide="qr-code" class="h-4 w-4"></i> Validasi QR
            </a>
            <a href="{{ route('pegawai.antrean.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-primary-700 px-3.5 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                <i data-lucide="plus" class="h-4 w-4"></i> Antrean Langsung
            </a>
        </div>
    </div>

    @if (! $pegawai->loket || ! $pegawai->loket->is_active || $layananLoket->isEmpty())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">
            Anda belum ditempatkan pada loket aktif atau loket Anda belum memiliki jenis layanan. Hubungi Admin.
        </div>
    @else
        {{-- SEDANG DIPANGGIL / DILAYANI --}}
        @if ($sedangBerjalan->isNotEmpty())
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($sedangBerjalan as $sb)
                    <section class="rounded-xl border border-primary-200 bg-primary-50/70 p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-3xl font-extrabold text-primary-900">{{ $sb->nomor_antrean }}</span>
                                    <x-badge :warna="$sb->status_warna">{{ $sb->status_label }}</x-badge>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-slate-800">{{ $sb->nama_pemilik }}</p>
                                <p class="text-xs text-slate-600">{{ $sb->jenisLayanan->nama }}</p>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @if ($sb->status === 'dipanggil')
                                    <form method="POST" action="{{ route('pegawai.antrean.mulai', $sb->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-primary-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-primary-900">
                                            Mulai Layani
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('pegawai.antrean.lewati', $sb->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg border border-red-300 bg-white px-3.5 py-2 text-xs font-semibold text-danger hover:bg-red-50">
                                            Lewati
                                        </button>
                                    </form>
                                @elseif ($sb->status === 'sedang_dilayani')
                                    <form method="POST" action="{{ route('pegawai.antrean.selesai', $sb->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-success px-4 py-2 text-xs font-semibold text-white hover:bg-green-700">
                                            Selesaikan Pelayanan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        @endif

        {{-- FILTER --}}
        <form method="GET" class="mt-6 mb-4 flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nomor antrean atau nama"
                   class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <select name="jenis_layanan_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua layanan loket ini</option>
                @foreach ($layananLoket as $l)
                    <option value="{{ $l->id }}" @selected((string) $layananId === (string) $l->id)>{{ $l->kode }} · {{ $l->nama }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Antrean aktif & dilewati</option>
                @foreach (\App\Models\Antrean::STATUS as $kode => $label)
                    <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
            @if ($q !== '' || $layananId || $status)
                <a href="{{ route('pegawai.antrean.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-100">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nomor</th>
                        <th class="px-4 py-3">Peserta / Pengunjung</th>
                        <th class="px-4 py-3">Layanan & Sesi</th>
                        <th class="px-4 py-3">Check-in QR</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($antrean as $a)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-3">
                                <p class="font-mono text-base font-bold text-primary-900">{{ $a->nomor_antrean }}</p>
                                <span class="text-[11px] uppercase text-slate-400">{{ $a->sumber }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-800">{{ $a->nama_pemilik }}</p>
                                <p class="text-xs text-slate-400">{{ $a->peserta?->no_hp ?? $a->no_hp_pengunjung ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-slate-700">{{ $a->jenisLayanan->nama }}</p>
                                <p class="text-xs text-slate-400">
                                    {{ substr((string) $a->jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $a->jadwal->jam_selesai, 0, 5) }} WIB
                                    @if ($a->estimasi_waktu) · Est. ~{{ substr((string) $a->estimasi_waktu, 0, 5) }} @endif
                                </p>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if ($a->divalidasi_at)
                                    <span class="rounded bg-green-100 px-2 py-0.5 font-semibold text-green-800">
                                        Hadir ({{ $a->divalidasi_at->format('H:i') }})
                                    </span>
                                @elseif ($a->sumber === 'langsung')
                                    <span class="text-slate-500">Datang langsung</span>
                                @else
                                    <span class="text-slate-400">Belum scan QR</span>
                                @endif
                            </td>
                            <td class="px-4 py-3"><x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge></td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-1.5">
                                    @if (in_array($a->status, ['menunggu', 'dilewati']))
                                        <form method="POST" action="{{ route('pegawai.antrean.panggil', $a->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded bg-primary-700 px-3 py-1 text-xs font-semibold text-white hover:bg-primary-900">
                                                {{ $a->status === 'dilewati' ? 'Panggil Ulang' : 'Panggil' }}
                                            </button>
                                        </form>
                                    @endif

                                    @if ($a->status === 'dipanggil')
                                        <form method="POST" action="{{ route('pegawai.antrean.mulai', $a->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded bg-primary-700 px-3 py-1 text-xs font-semibold text-white hover:bg-primary-900">
                                                Mulai Layani
                                            </button>
                                        </form>
                                    @endif

                                    @if ($a->status === 'sedang_dilayani')
                                        <form method="POST" action="{{ route('pegawai.antrean.selesai', $a->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded bg-success px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">
                                                Selesai
                                            </button>
                                        </form>
                                    @endif

                                    @if (in_array($a->status, ['menunggu', 'dipanggil']))
                                        <form method="POST" action="{{ route('pegawai.antrean.lewati', $a->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded border border-red-300 px-2.5 py-1 text-xs font-semibold text-danger hover:bg-red-50">
                                                Lewati
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-400">Tidak ada antrean hari ini pada loket Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $antrean->links() }}</div>
    @endif
@endsection
