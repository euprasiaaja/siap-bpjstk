@extends('layouts.admin')

@section('title', 'Data Antrean')

@section('content')
    <h1 class="text-2xl font-bold text-primary-900">Monitoring Data Antrean</h1>
    <p class="mb-6 mt-1 text-sm text-slate-500">Pantau antrean online maupun datang langsung di seluruh layanan dan loket.</p>

    <form method="GET" class="mb-4 grid gap-2 sm:grid-cols-12">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nomor antrean atau nama peserta"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-3">
        <input type="date" name="tanggal" value="{{ $tanggal }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
        <select name="jenis_layanan_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
            <option value="">Semua layanan</option>
            @foreach ($layananList as $l)
                <option value="{{ $l->id }}" @selected((string) $layananId === (string) $l->id)>{{ $l->kode }} · {{ $l->nama }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
            <option value="">Semua status</option>
            @foreach (\App\Models\Antrean::STATUS as $kode => $label)
                <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="sumber" class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-1">
            <option value="">Sumber</option>
            <option value="online" @selected($sumber === 'online')>Online</option>
            <option value="langsung" @selected($sumber === 'langsung')>Langsung</option>
        </select>
        <div class="flex gap-2 sm:col-span-2">
            <button type="submit" class="flex-1 rounded-lg bg-slate-800 px-3 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
            @if ($q !== '' || $tanggal || $layananId || $status || $sumber)
                <a href="{{ route('admin.antrean.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-100">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nomor</th>
                    <th class="px-4 py-3">Peserta / Pengunjung</th>
                    <th class="px-4 py-3">Layanan & Jadwal</th>
                    <th class="px-4 py-3">Loket / Petugas</th>
                    <th class="px-4 py-3">Sumber</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($antrean as $a)
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-sm font-bold text-primary-900">{{ $a->nomor_antrean }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-800">{{ $a->nama_pemilik }}</p>
                            <p class="text-xs text-slate-400">{{ $a->peserta?->no_hp ?? $a->no_hp_pengunjung ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-700">{{ $a->jenisLayanan->nama }}</p>
                            <p class="text-xs text-slate-400">
                                {{ $a->tanggal_kunjungan->translatedFormat('d M Y') }} ·
                                {{ substr((string) $a->jadwal->jam_mulai, 0, 5) }}–{{ substr((string) $a->jadwal->jam_selesai, 0, 5) }} WIB
                            </p>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $a->loket?->nama ?? '-' }}
                            @if ($a->pegawai?->user)
                                <span class="block text-slate-400">{{ $a->pegawai->user->name }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs uppercase text-slate-500">{{ $a->sumber }}</td>
                        <td class="px-4 py-3"><x-badge :warna="$a->status_warna">{{ $a->status_label }}</x-badge></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.antrean.show', $a->id) }}" class="font-semibold text-primary-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-slate-400">Tidak ada data antrean.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $antrean->links() }}</div>
@endsection
