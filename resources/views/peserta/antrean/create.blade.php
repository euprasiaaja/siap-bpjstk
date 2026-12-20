@extends('layouts.peserta')

@section('title', 'Reservasi Antrean')

@section('content')
    <a href="{{ route('peserta.antrean.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-slate-800">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
    </a>
    <h1 class="mt-2 text-2xl font-bold text-primary-900">Reservasi Antrean Online</h1>
    <p class="mt-1 text-sm text-slate-500">Pilih jenis layanan, tanggal kunjungan, dan jam pelayanan yang tersedia.</p>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <form method="POST" action="{{ route('peserta.antrean.store') }}"
              class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            @csrf

            {{-- 1. JENIS LAYANAN --}}
            <div>
                <label class="block text-sm font-semibold text-slate-800">
                    1. Pilih Jenis Layanan <span class="text-danger">*</span>
                </label>

                @if ($layanan->isEmpty())
                    <p class="mt-2 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                        Belum ada jenis layanan yang aktif saat ini.
                    </p>
                @else
                    <div class="mt-2 grid gap-3 sm:grid-cols-3">
                        @foreach ($layanan as $item)
                            <label class="relative flex cursor-pointer flex-col rounded-xl border border-slate-200 p-4 transition hover:border-primary-500 has-checked:border-primary-700 has-checked:bg-primary-50/70 has-checked:ring-2 has-checked:ring-primary-500/20">
                                <input type="radio" name="jenis_layanan_id" value="{{ $item->id }}"
                                       class="sr-only layanan-radio"
                                       @checked((string) $layananPilihan === (string) $item->id) required>
                                <div class="flex items-center justify-between">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-700 text-sm font-bold text-white">
                                        {{ $item->kode }}
                                    </span>
                                    <span class="text-xs text-slate-400">~{{ $item->durasi_menit }} mnt</span>
                                </div>
                                <p class="mt-2.5 text-sm font-semibold text-slate-800">{{ $item->nama }}</p>
                                @if ($item->deskripsi)
                                    <p class="mt-1 text-xs text-slate-500">{{ $item->deskripsi }}</p>
                                @endif
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('jenis_layanan_id') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

            {{-- 2. TANGGAL KUNJUNGAN --}}
            <div>
                <label for="tanggal_kunjungan" class="block text-sm font-semibold text-slate-800">
                    2. Pilih Tanggal Kunjungan <span class="text-danger">*</span>
                </label>

                <input id="tanggal_kunjungan" name="tanggal_kunjungan" type="date"
                       value="{{ $tanggalPilihan }}" min="{{ $tanggalMin }}" max="{{ $tanggalMax }}" required
                       class="mt-2 block w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                @error('tanggal_kunjungan') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror

                @if ($tanggalTersedia->isNotEmpty())
                    <div class="mt-2.5">
                        <p class="text-xs text-slate-500">Tanggal jadwal tersedia:</p>
                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                            @foreach ($tanggalTersedia->take(7) as $tgl)
                                @php $carbonTgl = \Illuminate\Support\Carbon::parse($tgl); @endphp
                                <button type="button" data-tanggal="{{ $tgl }}"
                                        class="tanggal-chip rounded-lg border px-2.5 py-1 text-xs font-medium transition
                                               {{ $tanggalPilihan === $tgl ? 'border-primary-700 bg-primary-700 text-white' : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}">
                                    {{ $carbonTgl->translatedFormat('D, d M') }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- 3. JAM PELAYANAN / SESI --}}
            <div>
                <label class="block text-sm font-semibold text-slate-800">
                    3. Pilih Jam Pelayanan <span class="text-danger">*</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">Kuota diperiksa otomatis oleh sistem agar tidak melebihi kapasitas.</p>

                <div id="jadwal-container" class="mt-2 grid gap-3 sm:grid-cols-3">
                    @forelse ($jadwalAwal as $j)
                        <label class="relative flex flex-col rounded-xl border p-4 transition {{ $j['tersedia'] ? 'cursor-pointer border-slate-200 hover:border-primary-500 has-checked:border-primary-700 has-checked:bg-primary-50/70 has-checked:ring-2 has-checked:ring-primary-500/20' : 'cursor-not-allowed border-slate-200 bg-slate-100 opacity-65' }}">
                            <input type="radio" name="jadwal_layanan_id" value="{{ $j['id'] }}" class="sr-only"
                                   @disabled(! $j['tersedia'])
                                   @checked((string) old('jadwal_layanan_id') === (string) $j['id']) required>
                            @if (! empty($j['nama_sesi']))
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">{{ $j['nama_sesi'] }}</p>
                            @endif
                            <p class="text-sm font-bold text-primary-900">{{ $j['jam_mulai'] }} – {{ $j['jam_selesai'] }} WIB</p>
                            <p class="mt-1 text-xs {{ $j['tersedia'] ? 'text-green-700' : 'text-red-700' }}">
                                @if ($j['sudah_lewat'])
                                    Sesi berakhir
                                @elseif ($j['sisa_kuota'] <= 0)
                                    Kuota penuh ({{ $j['kuota'] }}/{{ $j['kuota'] }})
                                @else
                                    Tersisa {{ $j['sisa_kuota'] }} dari {{ $j['kuota'] }} kuota
                                @endif
                            </p>
                            @if ($j['estimasi_berikutnya'])
                                <p class="mt-1.5 text-[11px] text-slate-500">Perkiraan ~{{ $j['estimasi_berikutnya'] }} WIB</p>
                            @endif
                        </label>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500 sm:col-span-3">
                            Tidak ada jadwal pelayanan pada tanggal dan layanan ini. Silakan pilih tanggal lain.
                        </div>
                    @endforelse
                </div>
                @error('jadwal_layanan_id') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

            {{-- 4. CATATAN OPSIONAL --}}
            <div>
                <label for="catatan" class="block text-sm font-medium text-slate-700">Keperluan / Catatan (opsional)</label>
                <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}" maxlength="255"
                       placeholder="Contoh: Klaim JHT atau pembaruan data kepesertaan"
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/30">
                @error('catatan') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                        class="rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Buat Reservasi & Dapatkan QR
                </button>
                <a href="{{ route('peserta.antrean.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm hover:bg-slate-100">
                    Batal
                </a>
            </div>
        </form>

        {{-- KETENTUAN --}}
        <aside class="h-fit space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-primary-900">Ketentuan Reservasi</h2>
            <ul class="space-y-3 text-sm text-slate-600">
                <li class="flex gap-2.5">
                    <i data-lucide="calendar" class="mt-0.5 h-4 w-4 shrink-0 text-primary-600"></i>
                    <span>Pemesanan dapat dilakukan hingga <strong>{{ $jarakHari }} hari</strong> ke depan.</span>
                </li>
                <li class="flex gap-2.5">
                    <i data-lucide="shield-alert" class="mt-0.5 h-4 w-4 shrink-0 text-primary-600"></i>
                    <span>Maksimal <strong>{{ $maksPerHari }} reservasi aktif</strong> per peserta pada tanggal kunjungan yang sama.</span>
                </li>
                <li class="flex gap-2.5">
                    <i data-lucide="clock" class="mt-0.5 h-4 w-4 shrink-0 text-primary-600"></i>
                    <span>Toleransi keterlambatan <strong>{{ $toleransiMenit }} menit</strong> sejak nomor dipanggil.</span>
                </li>
                <li class="flex gap-2.5">
                    <i data-lucide="x-circle" class="mt-0.5 h-4 w-4 shrink-0 text-primary-600"></i>
                    <span>Pembatalan hanya dapat dilakukan paling lambat <strong>{{ $batasBatalJam }} jam</strong> sebelum jam pelayanan dimulai.</span>
                </li>
            </ul>

            <div class="rounded-lg bg-yellow-50 p-3.5 text-xs leading-relaxed text-yellow-900">
                <strong>Catatan Estimasi Waktu:</strong>
                Perkiraan waktu pelayanan dihitung berdasarkan antrean pada sesi tersebut dan
                <strong>bukan merupakan waktu pelayanan yang dijamin</strong>.
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const layananRadios = document.querySelectorAll('.layanan-radio');
            const tanggalInput = document.getElementById('tanggal_kunjungan');
            const chips = document.querySelectorAll('.tanggal-chip');
            const container = document.getElementById('jadwal-container');
            const endpoint = @json(route('peserta.antrean.jadwal'));

            function layananDipilih() {
                const checked = document.querySelector('.layanan-radio:checked');
                return checked ? checked.value : '';
            }

            function perbaruiChipAktif(tgl) {
                chips.forEach((chip) => {
                    const aktif = chip.dataset.tanggal === tgl;
                    chip.classList.toggle('border-primary-700', aktif);
                    chip.classList.toggle('bg-primary-700', aktif);
                    chip.classList.toggle('text-white', aktif);
                    chip.classList.toggle('border-slate-200', !aktif);
                    chip.classList.toggle('bg-slate-50', !aktif);
                    chip.classList.toggle('text-slate-700', !aktif);
                });
            }

            function renderPesan(teks) {
                container.replaceChildren();
                const div = document.createElement('div');
                div.className = 'rounded-lg border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500 sm:col-span-3';
                div.textContent = teks;
                container.appendChild(div);
            }

            function renderJadwal(daftar) {
                container.replaceChildren();
                if (!daftar || daftar.length === 0) {
                    renderPesan('Tidak ada jadwal pelayanan pada tanggal dan layanan ini. Silakan pilih tanggal lain.');
                    return;
                }

                daftar.forEach((j) => {
                    const label = document.createElement('label');
                    label.className = 'relative flex flex-col rounded-xl border p-4 transition ' + (
                        j.tersedia
                            ? 'cursor-pointer border-slate-200 hover:border-primary-500 has-checked:border-primary-700 has-checked:bg-primary-50/70 has-checked:ring-2 has-checked:ring-primary-500/20'
                            : 'cursor-not-allowed border-slate-200 bg-slate-100 opacity-65'
                    );

                    const radio = document.createElement('input');
                    radio.type = 'radio';
                    radio.name = 'jadwal_layanan_id';
                    radio.value = String(j.id);
                    radio.className = 'sr-only';
                    radio.required = true;
                    radio.disabled = !j.tersedia;
                    label.appendChild(radio);

                    if (j.nama_sesi) {
                        const sesi = document.createElement('p');
                        sesi.className = 'text-[11px] font-semibold uppercase tracking-wide text-slate-400';
                        sesi.textContent = j.nama_sesi;
                        label.appendChild(sesi);
                    }

                    const jam = document.createElement('p');
                    jam.className = 'text-sm font-bold text-primary-900';
                    jam.textContent = j.jam_mulai + ' – ' + j.jam_selesai + ' WIB';
                    label.appendChild(jam);

                    const kuota = document.createElement('p');
                    kuota.className = 'mt-1 text-xs ' + (j.tersedia ? 'text-green-700' : 'text-red-700');
                    if (j.sudah_lewat) {
                        kuota.textContent = 'Sesi berakhir';
                    } else if (j.sisa_kuota <= 0) {
                        kuota.textContent = 'Kuota penuh (' + j.kuota + '/' + j.kuota + ')';
                    } else {
                        kuota.textContent = 'Tersisa ' + j.sisa_kuota + ' dari ' + j.kuota + ' kuota';
                    }
                    label.appendChild(kuota);

                    if (j.estimasi_berikutnya) {
                        const est = document.createElement('p');
                        est.className = 'mt-1.5 text-[11px] text-slate-500';
                        est.textContent = 'Perkiraan ~' + j.estimasi_berikutnya + ' WIB';
                        label.appendChild(est);
                    }

                    container.appendChild(label);
                });
            }

            async function muatJadwal() {
                const layananId = layananDipilih();
                const tanggal = tanggalInput.value;
                perbaruiChipAktif(tanggal);

                if (!layananId || !tanggal) {
                    renderPesan('Pilih jenis layanan dan tanggal terlebih dahulu.');
                    return;
                }

                renderPesan('Memuat jadwal tersedia...');

                try {
                    const url = new URL(endpoint, window.location.origin);
                    url.searchParams.set('jenis_layanan_id', layananId);
                    url.searchParams.set('tanggal', tanggal);

                    const res = await fetch(url.toString(), {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (!res.ok) {
                        renderPesan('Tanggal tidak valid atau di luar batas reservasi.');
                        return;
                    }

                    const json = await res.json();
                    renderJadwal(json.jadwal);
                } catch (e) {
                    renderPesan('Gagal memuat jadwal. Silakan muat ulang halaman.');
                }
            }

            layananRadios.forEach((r) => r.addEventListener('change', muatJadwal));
            tanggalInput.addEventListener('change', muatJadwal);
            chips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    tanggalInput.value = chip.dataset.tanggal;
                    muatJadwal();
                });
            });
        })();
    </script>
@endsection
