<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AntreanExport;
use App\Exports\LaporanGabunganExport;
use App\Exports\PengaduanExport;
use App\Http\Controllers\Controller;
use App\Models\AktivitasUser;
use App\Models\Antrean;
use App\Models\JenisLayanan;
use App\Models\KategoriPengaduan;
use App\Models\Pengaduan;
use App\Models\Penilaian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->bangunData($request, 25);

        return view('admin.laporan.index', array_merge($data, [
            'kategoriList' => KategoriPengaduan::orderBy('nama')->get(),
            'layananList' => JenisLayanan::orderBy('kode')->get(),
        ]));
    }

    public function pdf(Request $request)
    {
        $data = $this->bangunData($request);
        $data['dicetakOleh'] = $request->user()->name;
        $data['dicetakPada'] = now()->translatedFormat('d F Y, H:i').' WIB';

        AktivitasUser::catat(
            'ekspor_laporan_pdf',
            "Ekspor PDF laporan periode {$data['dari']} s.d. {$data['sampai']}"
        );

        $pdf = Pdf::loadView('admin.laporan.pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->download("laporan-siap-bpjstk-{$data['dari']}-{$data['sampai']}.pdf");
    }

    public function excel(Request $request)
    {
        $f = $this->filterTervalidasi($request);

        AktivitasUser::catat(
            'ekspor_laporan_excel',
            "Ekspor Excel gabungan periode {$f['dari']} s.d. {$f['sampai']}"
        );

        return Excel::download(
            new LaporanGabunganExport(
                $f['dari'],
                $f['sampai'],
                $f['status_pengaduan'],
                $f['kategori_id'],
                $f['status_antrean'],
                $f['jenis_layanan_id'],
            ),
            "laporan-siap-bpjstk-{$f['dari']}-{$f['sampai']}.xlsx"
        );
    }

    public function excelPengaduan(Request $request)
    {
        $f = $this->filterTervalidasi($request);

        AktivitasUser::catat(
            'ekspor_laporan_excel',
            "Ekspor Excel pengaduan periode {$f['dari']} s.d. {$f['sampai']}"
        );

        return Excel::download(
            new PengaduanExport($f['dari'], $f['sampai'], $f['status_pengaduan'], $f['kategori_id']),
            "laporan-pengaduan-{$f['dari']}-{$f['sampai']}.xlsx"
        );
    }

    public function excelAntrean(Request $request)
    {
        $f = $this->filterTervalidasi($request);

        AktivitasUser::catat(
            'ekspor_laporan_excel',
            "Ekspor Excel antrean periode {$f['dari']} s.d. {$f['sampai']}"
        );

        return Excel::download(
            new AntreanExport($f['dari'], $f['sampai'], $f['status_antrean'], $f['jenis_layanan_id']),
            "laporan-antrean-{$f['dari']}-{$f['sampai']}.xlsx"
        );
    }

    private function filterTervalidasi(Request $request): array
    {
        $data = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
            'status_pengaduan' => ['nullable', Rule::in(array_keys(Pengaduan::STATUS))],
            'kategori_id' => ['nullable', 'integer', Rule::exists('kategori_pengaduan', 'id')],
            'status_antrean' => ['nullable', Rule::in(array_keys(Antrean::STATUS))],
            'jenis_layanan_id' => ['nullable', 'integer', Rule::exists('jenis_layanan', 'id')],
        ]);

        $dari = $data['dari'] ?? today()->startOfMonth()->toDateString();
        $sampai = $data['sampai'] ?? today()->toDateString();
        if ($sampai < $dari) {
            $sampai = $dari;
        }

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'status_pengaduan' => $data['status_pengaduan'] ?? null,
            'kategori_id' => isset($data['kategori_id']) ? (int) $data['kategori_id'] : null,
            'status_antrean' => $data['status_antrean'] ?? null,
            'jenis_layanan_id' => isset($data['jenis_layanan_id']) ? (int) $data['jenis_layanan_id'] : null,
        ];
    }

    private function bangunData(Request $request, ?int $batasBaris = null): array
    {
        $f = $this->filterTervalidasi($request);

        $pengaduanQuery = Pengaduan::with(['kategori', 'peserta.user', 'pegawai.user'])
            ->whereDate('created_at', '>=', $f['dari'])
            ->whereDate('created_at', '<=', $f['sampai'])
            ->when($f['status_pengaduan'], fn ($q) => $q->where('status', $f['status_pengaduan']))
            ->when($f['kategori_id'], fn ($q) => $q->where('kategori_id', $f['kategori_id']));

        $antreanQuery = Antrean::with(['jenisLayanan', 'jadwal', 'peserta.user', 'loket', 'pegawai.user'])
            ->whereDate('tanggal_kunjungan', '>=', $f['dari'])
            ->whereDate('tanggal_kunjungan', '<=', $f['sampai'])
            ->when($f['status_antrean'], fn ($q) => $q->where('status', $f['status_antrean']))
            ->when($f['jenis_layanan_id'], fn ($q) => $q->where('jenis_layanan_id', $f['jenis_layanan_id']));

        $penilaianAvg = Penilaian::whereDate('created_at', '>=', $f['dari'])
            ->whereDate('created_at', '<=', $f['sampai'])
            ->avg('rating');

        $ringkasan = [
            'total_pengaduan' => (clone $pengaduanQuery)->count(),
            'pengaduan_selesai' => (clone $pengaduanQuery)->where('status', 'selesai')->count(),
            'pengaduan_ditolak' => (clone $pengaduanQuery)->where('status', 'ditolak')->count(),
            'total_antrean' => (clone $antreanQuery)->count(),
            'antrean_selesai' => (clone $antreanQuery)->where('status', 'selesai')->count(),
            'rata_rating' => $penilaianAvg ? number_format((float) $penilaianAvg, 1) : '-',
        ];

        $pengaduanList = (clone $pengaduanQuery)->latest();
        $antreanList = (clone $antreanQuery)->orderByDesc('tanggal_kunjungan')->latest('id');

        if ($batasBaris) {
            $pengaduanList->take($batasBaris);
            $antreanList->take($batasBaris);
        }

        return array_merge($f, [
            'ringkasan' => $ringkasan,
            'pengaduan' => $pengaduanList->get(),
            'antrean' => $antreanList->get(),
        ]);
    }
}
