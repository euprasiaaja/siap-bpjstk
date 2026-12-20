<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanGabunganExport implements WithMultipleSheets
{
    public function __construct(
        private readonly string $dari,
        private readonly string $sampai,
        private readonly ?string $statusPengaduan = null,
        private readonly ?int $kategoriId = null,
        private readonly ?string $statusAntrean = null,
        private readonly ?int $jenisLayananId = null,
    ) {}

    public function sheets(): array
    {
        return [
            new PengaduanExport($this->dari, $this->sampai, $this->statusPengaduan, $this->kategoriId),
            new AntreanExport($this->dari, $this->sampai, $this->statusAntrean, $this->jenisLayananId),
        ];
    }
}
