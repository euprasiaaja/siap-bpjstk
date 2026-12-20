<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SIAP BPJSTK</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; margin: 16px; }
        .header { border-bottom: 2px solid #0f2a5c; padding-bottom: 8px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 16px; color: #0f2a5c; }
        .header p { margin: 2px 0 0; font-size: 9px; color: #475569; }
        .meta { margin-bottom: 12px; font-size: 9px; color: #475569; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: center; background: #f8fafc; }
        .summary .label { font-size: 8px; color: #64748b; display: block; }
        .summary .val { font-size: 13px; font-weight: bold; color: #0f2a5c; }
        h2 { font-size: 12px; color: #0f2a5c; margin: 14px 0 6px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.data th { background: #0f2a5c; color: #ffffff; text-align: left; padding: 5px 6px; font-size: 9px; }
        table.data td { border: 1px solid #cbd5e1; padding: 4px 6px; font-size: 9px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .footer { margin-top: 16px; border-top: 1px solid #cbd5e1; padding-top: 6px; font-size: 8px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SIAP BPJSTK — Laporan Pengaduan &amp; Antrean</h1>
        <p>Sistem Informasi Antrean dan Pengaduan · Kerja Praktik Cabang Medan Kota (Data Simulasi/Dummy)</p>
    </div>

    <div class="meta">
        <strong>Periode:</strong> {{ \Illuminate\Support\Carbon::parse($dari)->translatedFormat('d F Y') }} s.d. {{ \Illuminate\Support\Carbon::parse($sampai)->translatedFormat('d F Y') }}
        &nbsp;|&nbsp; <strong>Dicetak oleh:</strong> {{ $dicetakOleh }}
        &nbsp;|&nbsp; <strong>Tanggal Cetak:</strong> {{ $dicetakPada }}
    </div>

    <table class="summary">
        <tr>
            <td><span class="label">Total Pengaduan</span><span class="val">{{ $ringkasan['total_pengaduan'] }}</span></td>
            <td><span class="label">Pengaduan Selesai</span><span class="val">{{ $ringkasan['pengaduan_selesai'] }}</span></td>
            <td><span class="label">Pengaduan Ditolak</span><span class="val">{{ $ringkasan['pengaduan_ditolak'] }}</span></td>
            <td><span class="label">Total Antrean</span><span class="val">{{ $ringkasan['total_antrean'] }}</span></td>
            <td><span class="label">Antrean Selesai</span><span class="val">{{ $ringkasan['antrean_selesai'] }}</span></td>
            <td><span class="label">Rata-rata Penilaian</span><span class="val">{{ $ringkasan['rata_rating'] }}</span></td>
        </tr>
    </table>

    <h2>1. Rekap Data Pengaduan ({{ $pengaduan->count() }} data)</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Nomor Tiket</th>
                <th>Tanggal</th>
                <th>Pelapor</th>
                <th>Kategori</th>
                <th>Judul</th>
                <th>Sumber</th>
                <th>Pegawai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengaduan as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nomor_tiket }}</td>
                    <td>{{ $p->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->nama_pemohon }}</td>
                    <td>{{ $p->kategori?->nama ?? '-' }}</td>
                    <td>{{ $p->judul }}</td>
                    <td>{{ strtoupper($p->sumber) }}</td>
                    <td>{{ $p->pegawai?->user?->name ?? '-' }}</td>
                    <td>{{ $p->status_label }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align: center; color: #64748b;">Tidak ada data pengaduan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Rekap Data Antrean ({{ $antrean->count() }} data)</h2>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Nomor</th>
                <th>Tanggal</th>
                <th>Sesi</th>
                <th>Peserta / Pengunjung</th>
                <th>Jenis Layanan</th>
                <th>Loket / Petugas</th>
                <th>Sumber</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($antrean as $a)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $a->nomor_antrean }}</td>
                    <td>{{ $a->tanggal_kunjungan?->format('d/m/Y') }}</td>
                    <td>{{ $a->jadwal ? substr((string) $a->jadwal->jam_mulai, 0, 5).'-'.substr((string) $a->jadwal->jam_selesai, 0, 5) : '-' }}</td>
                    <td>{{ $a->nama_pemilik }}</td>
                    <td>{{ $a->jenisLayanan?->nama ?? '-' }}</td>
                    <td>{{ $a->loket?->nama ?? '-' }}{{ $a->pegawai?->user ? ' ('.$a->pegawai->user->name.')' : '' }}</td>
                    <td>{{ strtoupper($a->sumber) }}</td>
                    <td>{{ $a->status_label }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align: center; color: #64748b;">Tidak ada data antrean pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan oleh sistem SIAP BPJSTK (proyek Kerja Praktik — bukan situs/dokumen resmi BPJS Ketenagakerjaan).
    </div>
</body>
</html>
