<?php

namespace App\Exports;

use App\Models\Pengaduan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PengaduanExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private int $baris = 0;

    public function __construct(
        private readonly string $dari,
        private readonly string $sampai,
        private readonly ?string $status = null,
        private readonly ?int $kategoriId = null,
    ) {}

    public function collection(): Collection
    {
        return Pengaduan::with(['kategori', 'peserta.user', 'pegawai.user', 'penilaian'])
            ->whereDate('created_at', '>=', $this->dari)
            ->whereDate('created_at', '<=', $this->sampai)
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->kategoriId, fn ($q) => $q->where('kategori_id', $this->kategoriId))
            ->latest()
            ->get();
    }

    public function title(): string
    {
        return 'Laporan Pengaduan';
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Tiket',
            'Tanggal Pengajuan',
            'Pelapor',
            'No. HP',
            'Kategori',
            'Judul Pengaduan',
            'Sumber',
            'Pegawai Ditugaskan',
            'Status',
            'Tanggal Selesai',
            'Penilaian',
        ];
    }

    /** @param Pengaduan $row */
    public function map($row): array
    {
        $this->baris++;

        return [
            $this->baris,
            $row->nomor_tiket,
            $row->created_at?->format('d/m/Y H:i') ?? '-',
            $row->nama_pemohon,
            $row->peserta?->no_hp ?? $row->no_hp_pelapor ?? '-',
            $row->kategori?->nama ?? '-',
            $row->judul,
            strtoupper($row->sumber),
            $row->pegawai?->user?->name ?? '-',
            $row->status_label,
            $row->selesai_at?->format('d/m/Y H:i') ?? '-',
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
