<?php

namespace App\Exports;

use App\Models\Antrean;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AntreanExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private int $baris = 0;

    public function __construct(
        private readonly string $dari,
        private readonly string $sampai,
        private readonly ?string $status = null,
        private readonly ?int $jenisLayananId = null,
    ) {}

    public function collection(): Collection
    {
        return Antrean::with(['jenisLayanan', 'jadwal', 'peserta.user', 'loket', 'pegawai.user', 'penilaian'])
            ->whereDate('tanggal_kunjungan', '>=', $this->dari)
            ->whereDate('tanggal_kunjungan', '<=', $this->sampai)
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->jenisLayananId, fn ($q) => $q->where('jenis_layanan_id', $this->jenisLayananId))
            ->orderByDesc('tanggal_kunjungan')
            ->latest('id')
            ->get();
    }

    public function title(): string
    {
        return 'Laporan Antrean';
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Antrean',
            'Tanggal Kunjungan',
            'Sesi / Jam',
            'Nama Peserta / Pengunjung',
            'No. HP',
            'Jenis Layanan',
            'Loket',
            'Petugas',
            'Sumber',
            'Status',
            'Penilaian',
        ];
    }

    /** @param Antrean $row */
    public function map($row): array
    {
        $this->baris++;

        $sesi = $row->jadwal
            ? substr((string) $row->jadwal->jam_mulai, 0, 5).' - '.substr((string) $row->jadwal->jam_selesai, 0, 5)
            : '-';

        return [
            $this->baris,
            $row->nomor_antrean,
            $row->tanggal_kunjungan?->format('d/m/Y') ?? '-',
            $sesi,
            $row->nama_pemilik,
            $row->peserta?->no_hp ?? $row->no_hp_pengunjung ?? '-',
            $row->jenisLayanan?->nama ?? '-',
            $row->loket?->nama ?? '-',
            $row->pegawai?->user?->name ?? '-',
            strtoupper($row->sumber),
            $row->status_label,
            $row->penilaian ? $row->penilaian->rating.'/5' : '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
