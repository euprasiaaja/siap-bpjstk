@extends('layouts.admin')

@section('title', 'Konfigurasi Operasional & Generate Massal')

@section('content')
    <a href="{{ route('admin.jadwal.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Jadwal dan Kuota
    </a>
    <h1 class="mt-2 text-2xl font-bold text-primary-900">Konfigurasi Operasional, Sesi Jumat & Generate Massal</h1>

    <div class="mt-4 rounded-xl border border-yellow-200 bg-yellow-50 px-5 py-3.5 text-xs leading-relaxed text-yellow-900">
        <strong>Catatan Penting:</strong> Sesi bawaan seperti 08:00–10:00, 10:00–12:00, dan 13:00–15:00 hanya merupakan
        <strong>data contoh awal</strong>, bukan jam operasional resmi kantor. Silakan sesuaikan hari operasional dan template sesi
        (hari reguler maupun hari Jumat terpisah) sesuai ketentuan resmi BPJS Ketenagakerjaan Cabang Medan Kota sebelum melakukan generate massal.
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- HARI OPERASIONAL --}}
        <section class="h-fit rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">1. Hari Operasional</h2>
            <p class="mt-1 text-xs text-slate-500">Pilih hari buka kantor. Hari Jumat menggunakan template sesi Jumat tersendiri.</p>

            <form method="POST" action="{{ route('admin.jadwal.operasional') }}" class="mt-4 space-y-2.5">
                @csrf
                @method('PUT')
                @foreach ($hariOperasional as $h)
                    <label class="flex items-center justify-between rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        <span class="font-medium text-slate-800">
                            {{ $h->nama_hari }}
                            @if ($h->is_jumat)
                                <span class="ml-1 rounded bg-blue-100 px-1.5 py-0.5 text-[10px] font-semibold text-blue-800">Template Jumat</span>
                            @endif
                        </span>
                        <input type="checkbox" name="hari_operasional[]" value="{{ $h->hari_ke }}"
                               @checked($h->is_operasional) class="h-4 w-4 rounded border-slate-300">
                    </label>
                @endforeach
                <button type="submit" class="mt-3 w-full rounded-lg bg-primary-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Simpan Hari Operasional
                </button>
            </form>

            {{-- GENERATE MASSAL --}}
            <div class="mt-8 border-t border-slate-200 pt-6">
                <h2 class="font-bold text-primary-900">3. Generate Jadwal Massal</h2>
                <p class="mt-1 text-xs text-slate-500">Otomatis mengisi jadwal pada hari operasional sesuai template Reguler vs Jumat.</p>

                <form method="POST" action="{{ route('admin.jadwal.generate') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-700">Jenis Layanan</label>
                        <select name="jenis_layanan_id" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="semua">Semua Layanan Aktif</option>
                            @foreach ($layananList as $l)
                                <option value="{{ $l->id }}">{{ $l->kode }} · {{ $l->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-field name="tanggal_mulai" label="Tanggal Mulai" type="date" :value="today()->toDateString()" :min="today()->toDateString()" required />
                    <x-field name="tanggal_selesai" label="Tanggal Selesai" type="date" :value="today()->addDays(14)->toDateString()" :min="today()->toDateString()" required />
                    <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                        Generate Jadwal Periode
                    </button>
                </form>
            </div>
        </section>

        {{-- TEMPLATE SESI REGULER & JUMAT --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- FORM TAMBAH TEMPLATE SESI --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-primary-900">2. Tambah Template Sesi (Reguler / Jumat)</h2>
                <form method="POST" action="{{ route('admin.jadwal.template.store') }}" class="mt-4 grid gap-3 sm:grid-cols-6">
                    @csrf
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-700">Kategori Hari</label>
                        <select name="tipe_hari" required class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="reguler">Hari Reguler</option>
                            <option value="jumat">Khusus Jumat</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-700">Layanan (opsional)</label>
                        <select name="jenis_layanan_id" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">Berlaku Umum (Semua)</option>
                            @foreach ($layananList as $l)
                                <option value="{{ $l->id }}">{{ $l->kode }} · {{ $l->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <x-field name="nama_sesi" label="Nama Sesi" required placeholder="Sesi 1" maxlength="50" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-field name="jam_mulai" label="Jam Mulai" type="time" required />
                    </div>
                    <div class="sm:col-span-2">
                        <x-field name="jam_selesai" label="Jam Selesai" type="time" required />
                    </div>
                    <div class="sm:col-span-2">
                        <x-field name="kuota_default" label="Kuota Sesi" type="number" min="1" max="500" value="10" required />
                    </div>
                    <div class="sm:col-span-6">
                        <button type="submit" class="rounded-lg bg-primary-700 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">
                            Tambah Template Sesi
                        </button>
                    </div>
                </form>
            </section>

            {{-- DAFTAR SESI REGULER & JUMAT --}}
            @foreach ([['Template Sesi Hari Reguler', $templateReguler], ['Template Sesi Khusus Hari Jumat', $templateJumat]] as [$judulSesi, $daftarTemplate])
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="font-bold text-primary-900">{{ $judulSesi }}</h3>
                    <div class="mt-4 space-y-3">
                        @forelse ($daftarTemplate as $t)
                            <div class="rounded-lg border border-slate-200 p-3.5">
                                <form method="POST" action="{{ route('admin.jadwal.template.update', $t->id) }}" class="grid items-center gap-2 sm:grid-cols-12">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="tipe_hari" value="{{ $t->tipe_hari }}">
                                    <select name="jenis_layanan_id" class="rounded border border-slate-300 px-2 py-1.5 text-xs sm:col-span-3">
                                        <option value="">Umum</option>
                                        @foreach ($layananList as $l)
                                            <option value="{{ $l->id }}" @selected((int) $t->jenis_layanan_id === (int) $l->id)>{{ $l->kode }} · {{ $l->nama }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="nama_sesi" value="{{ $t->nama_sesi }}" required maxlength="50"
                                           class="rounded border border-slate-300 px-2 py-1.5 text-xs sm:col-span-3">
                                    <input type="time" name="jam_mulai" value="{{ substr((string) $t->jam_mulai, 0, 5) }}" required
                                           class="rounded border border-slate-300 px-2 py-1.5 text-xs sm:col-span-2">
                                    <input type="time" name="jam_selesai" value="{{ substr((string) $t->jam_selesai, 0, 5) }}" required
                                           class="rounded border border-slate-300 px-2 py-1.5 text-xs sm:col-span-2">
                                    <input type="number" name="kuota_default" value="{{ $t->kuota_default }}" min="1" max="500" required
                                           class="rounded border border-slate-300 px-2 py-1.5 text-xs sm:col-span-1">
                                    <button type="submit" class="rounded bg-slate-800 px-2 py-1.5 text-xs font-semibold text-white hover:bg-slate-900 sm:col-span-1">
                                        Simpan
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.jadwal.template.destroy', $t->id) }}"
                                      onsubmit="return confirm('Hapus template sesi ini?')" class="mt-2 text-right">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-danger hover:underline">Hapus template</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">Belum ada template sesi untuk kategori ini.</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </div>
@endsection
