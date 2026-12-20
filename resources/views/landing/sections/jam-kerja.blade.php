@if (! empty($jamKerja['ada_jadwal']))
    <section id="jam-kerja" class="border-y border-slate-200/80 bg-surface-muted py-14 sm:py-16">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-14">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="font-heading text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        Jam Kerja Pelayanan
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 sm:text-base">
                        Jadwal operasional pelayanan tatap muka (Waktu Indonesia Barat / WIB).
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-bold {{ $jamKerja['sedang_buka'] ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-slate-300 bg-white text-slate-700' }}">
                    <span class="h-2.5 w-2.5 rounded-full {{ $jamKerja['sedang_buka'] ? 'bg-brand-green' : 'bg-slate-400' }}"></span>
                    <span>Status Sekarang ({{ $jamKerja['waktu_wib_label'] }}): {{ $jamKerja['status_teks'] }}</span>
                </div>
            </div>

            <div class="mt-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-xs">
                <table class="w-full min-w-[480px] text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50/90 text-xs font-bold tracking-wide text-slate-600 uppercase">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Hari</th>
                            <th scope="col" class="px-5 py-3.5">Jam Operasional</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($jamKerja['baris'] as $baris)
                            <tr @if ($baris['is_hari_ini']) data-hari-ini="true" aria-current="date" @endif
                                class="{{ $baris['is_hari_ini'] ? 'bg-surface-blue/70 font-semibold text-slate-900' : 'text-slate-700' }}">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <span>{{ $baris['hari'] }}</span>
                                        @if ($baris['is_hari_ini'])
                                            <span class="rounded-md bg-brand-blue px-2 py-0.5 text-[11px] font-bold text-white">
                                                Hari Ini
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    {{ $baris['jam'] }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if ($baris['is_hari_ini'])
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $jamKerja['sedang_buka'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-800' }}">
                                            {{ $baris['status_label'] }}
                                        </span>
                                    @elseif (! $baris['operasional'])
                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            Tutup
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-brand-blue">
                                            Hari Kerja
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (! empty($kantor['catatan_jam_kerja']))
                <p class="mt-3 text-xs text-slate-600">{{ $kantor['catatan_jam_kerja'] }}</p>
            @endif
        </div>
    </section>
@endif
