@php
    $maksLampiran = $pengaturanFaq['maksLampiran'] ?? 3;
    $maksUkuranMb = $pengaturanFaq['maksUkuranMb'] ?? 2;

    $daftarFaq = [
        [
            'tanya' => 'Bagaimana cara mengajukan pengaduan online di SIAP BPJSTK?',
            'jawab' => 'Masuk ke akun peserta, buka menu Pengaduan, pilih kategori masalah, isi judul serta deskripsi secara jelas, unggah bukti pendukung bila diperlukan, lalu kirim. Sistem akan menerbitkan nomor tiket otomatis dengan format PGD-YYYYMMDD-001.',
        ],
        [
            'tanya' => 'Bagaimana ketentuan unggah lampiran bukti pengaduan?',
            'jawab' => "Anda dapat mengunggah maksimal {$maksLampiran} berkas bukti pendukung dengan ukuran tiap berkas maksimal {$maksUkuranMb} MB dalam format gambar atau PDF.",
        ],
        [
            'tanya' => 'Bagaimana sistem antrean online dan estimasi waktu bekerja?',
            'jawab' => 'Setelah memilih jenis layanan, tanggal kunjungan, dan sesi yang kuotanya masih tersedia, sistem menerbitkan nomor antrean (misalnya A-001) beserta QR Code untuk divalidasi petugas saat tiba di kantor. Perkiraan waktu tunggu bersifat estimasi dan menyesuaikan kondisi antrean di loket.',
        ],
        [
            'tanya' => 'Apakah peserta yang datang langsung ke kantor tetap dilayani?',
            'jawab' => 'Ya. Petugas tetap dapat mencatat pengaduan maupun pendaftaran antrean secara langsung pada loket pelayanan selama kuota sesi jadwal yang aktif masih tersedia.',
        ],
    ];
@endphp

<section id="faq" class="bg-surface-white py-16 sm:py-20">
    <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Ringkasan jawaban terkait penggunaan modul pengaduan dan reservasi antrean kunjungan.
                </p>

                @if (! empty($kantor['telepon']))
                    <div class="mt-6 rounded-2xl border border-slate-200 bg-surface-muted p-5">
                        <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">Bantuan Kantor Cabang</p>
                        <p class="mt-1.5 text-sm font-semibold text-slate-900">{{ $kantor['telepon'] }}</p>
                        @if (! empty($kantor['telepon_href']))
                            <a href="{{ $kantor['telepon_href'] }}"
                               class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-blue hover:underline">
                                <i data-lucide="phone-call" class="h-3.5 w-3.5"></i>
                                <span>Hubungi Sekarang</span>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="space-y-3 lg:col-span-8">
                @foreach ($daftarFaq as $item)
                    <details class="group rounded-2xl border border-slate-200 bg-white transition open:border-brand-blue/40 open:shadow-sm">
                        <summary class="flex cursor-pointer items-center justify-between gap-4 px-5 py-4 font-heading text-sm font-bold text-slate-900 sm:text-base">
                            <span>{{ $item['tanya'] }}</span>
                            <i data-lucide="chevron-down" class="h-5 w-5 shrink-0 text-slate-500 transition group-open:rotate-180 group-open:text-brand-blue"></i>
                        </summary>
                        <div class="border-t border-slate-100 px-5 py-4 text-sm leading-relaxed text-slate-600">
                            {{ $item['jawab'] }}
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
