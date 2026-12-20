@extends('layouts.pegawai')

@section('title', 'Tangani '.$pengaduan->nomor_tiket)

@section('content')
    <a href="{{ route('pegawai.pengaduan.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Pengaduan Ditugaskan
    </a>

    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-mono text-2xl font-bold text-primary-900">{{ $pengaduan->nomor_tiket }}</h1>
        <x-badge :warna="$pengaduan->status_warna">{{ $pengaduan->status_label }}</x-badge>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">

            {{-- DETAIL --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $pengaduan->kategori->nama }}</p>
                <h2 class="mt-1 text-lg font-bold text-slate-800">{{ $pengaduan->judul }}</h2>

                <div class="mt-3 rounded-lg bg-slate-50 px-4 py-2.5 text-xs text-slate-600">
                    Pelapor: <strong>{{ $pengaduan->nama_pemohon }}</strong>
                    @if ($pengaduan->peserta)
                        · NIK: <span class="font-mono">{{ $pengaduan->peserta->nik }}</span>
                        · HP: {{ $pengaduan->peserta->no_hp }}
                    @elseif ($pengaduan->no_hp_pelapor)
                        · HP: {{ $pengaduan->no_hp_pelapor }}
                    @endif
                </div>

                <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $pengaduan->deskripsi }}</p>

                @if ($pengaduan->lampiran->isNotEmpty())
                    <div class="mt-5 border-t border-slate-100 pt-4">
                        <p class="text-sm font-semibold text-slate-700">Lampiran Bukti</p>
                        <ul class="mt-2 space-y-2">
                            @foreach ($pengaduan->lampiran as $l)
                                <li>
                                    <a href="{{ route('pegawai.pengaduan.lampiran', [$pengaduan->id, $l->id]) }}"
                                       class="inline-flex items-center gap-2 text-sm text-primary-600 hover:underline">
                                        <i data-lucide="paperclip" class="h-4 w-4"></i>
                                        {{ $l->nama_asli }}
                                        <span class="text-xs text-slate-400">({{ number_format($l->ukuran / 1024, 0) }} KB)</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            {{-- TANGGAPAN & PEMBARUAN STATUS --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-primary-900">Tanggapan & Penanganan</h2>

                <div class="mt-4 space-y-3">
                    @forelse ($pengaduan->tanggapan as $t)
                        @php $dariPetugas = $t->user_id === auth()->id(); @endphp
                        <div class="flex {{ $dariPetugas ? 'justify-end' : '' }}">
                            <div class="max-w-[85%] rounded-xl px-4 py-3 text-sm {{ $dariPetugas ? 'bg-primary-50' : 'bg-slate-100' }}">
                                <p class="text-xs font-semibold {{ $dariPetugas ? 'text-primary-700' : 'text-slate-600' }}">
                                    {{ $dariPetugas ? 'Anda' : $t->user->name }}
                                </p>
                                <p class="mt-1 whitespace-pre-line text-slate-700">{{ $t->isi }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">{{ $t->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Belum ada tanggapan. Berikan tanggapan pertama di bawah.</p>
                    @endforelse
                </div>

                @if ($pengaduan->bisaDitanganiPegawai())
                    <form method="POST" action="{{ route('pegawai.pengaduan.tanggapi', $pengaduan->id) }}"
                          class="mt-5 space-y-4 border-t border-slate-100 pt-5">
                        @csrf
                        <div>
                            <label for="isi" class="block text-sm font-medium text-slate-700">Tanggapan Petugas <span class="text-danger">*</span></label>
                            <textarea id="isi" name="isi" rows="4" required minlength="3" maxlength="2000"
                                      placeholder="Tuliskan hasil pemeriksaan atau arahan untuk peserta..."
                                      class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none">{{ old('isi') }}</textarea>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700">Perbarui Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" required
                                    class="mt-1 block w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <option value="diproses" @selected(old('status', $pengaduan->status) === 'diproses')>Diproses (tetap ditangani)</option>
                                <option value="menunggu_peserta" @selected(old('status', $pengaduan->status) === 'menunggu_peserta')>Menunggu Peserta (butuh balasan peserta)</option>
                                <option value="selesai" @selected(old('status', $pengaduan->status) === 'selesai')>Selesai</option>
                            </select>
                        </div>

                        <button type="submit" class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                            Kirim Tanggapan & Simpan Status
                        </button>
                    </form>
                @else
                    <p class="mt-4 rounded-lg bg-slate-100 px-4 py-3 text-xs text-slate-600">
                        Pengaduan ini berstatus <strong>{{ $pengaduan->status_label }}</strong> dan tidak memerlukan pembaruan lagi.
                    </p>
                @endif
            </section>
        </div>

        {{-- RIWAYAT --}}
        <aside class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-bold text-primary-900">Riwayat Pengaduan</h2>
            <ol class="relative space-y-4 border-l-2 border-slate-200 pl-5">
                @foreach ($pengaduan->riwayat as $r)
                    <li class="relative">
                        <span class="absolute -left-[25px] top-1 h-2.5 w-2.5 rounded-full {{ $loop->last ? 'bg-primary-700' : 'bg-slate-300' }}"></span>
                        <p class="text-xs font-bold text-slate-800">{{ \App\Models\Pengaduan::STATUS[$r->status_baru] ?? $r->status_baru }}</p>
                        @if ($r->keterangan)
                            <p class="text-xs text-slate-500">{{ $r->keterangan }}</p>
                        @endif
                        <p class="text-[11px] text-slate-400">
                            {{ $r->created_at->translatedFormat('d M Y, H:i') }}
                            @if ($r->user) · {{ $r->user->name }} @endif
                        </p>
                    </li>
                @endforeach
            </ol>
        </aside>
    </div>
@endsection
