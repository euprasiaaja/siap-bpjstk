<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pegawai\StoreAntreanLangsungRequest;
use App\Models\Antrean;
use App\Models\JadwalLayanan;
use App\Models\Pegawai;
use App\Models\Peserta;
use App\Services\AntreanService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AntreanController extends Controller
{
    /** Daftar & pemanggilan antrean hari ini sesuai loket/jenis layanan pegawai. */
    public function index(Request $request)
    {
        $pegawai = $this->pegawai();
        $layananIds = $pegawai->jenisLayananIds();

        $baseQuery = Antrean::with(['jenisLayanan', 'jadwal', 'peserta.user', 'loket', 'pegawai.user'])
            ->hariIni()
            ->when(
                count($layananIds) > 0,
                fn ($q) => $q->whereIn('jenis_layanan_id', $layananIds),
                fn ($q) => $q->whereRaw('1 = 0')
            );

        $sedangBerjalan = (clone $baseQuery)
            ->whereIn('status', ['dipanggil', 'sedang_dilayani'])
            ->orderBy('dipanggil_at')
            ->get();

        $daftarQuery = (clone $baseQuery)->orderBy('nomor_urut');

        $status = $request->query('status');
        if ($status && array_key_exists($status, Antrean::STATUS)) {
            $daftarQuery->where('status', $status);
        } else {
            $daftarQuery->whereIn('status', ['menunggu', 'dipanggil', 'sedang_dilayani', 'dilewati']);
        }

        $layananId = $request->query('jenis_layanan_id');
        if ($layananId) {
            $daftarQuery->where('jenis_layanan_id', (int) $layananId);
        }

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $daftarQuery->where(fn ($w) => $w
                ->where('nomor_antrean', 'like', "%{$q}%")
                ->orWhere('nama_pengunjung', 'like', "%{$q}%")
                ->orWhereHas('peserta.user', fn ($u) => $u->where('name', 'like', "%{$q}%")));
        }

        return view('pegawai.antrean.index', [
            'pegawai' => $pegawai,
            'layananLoket' => $pegawai->loket?->is_active ? $pegawai->loket->jenisLayanan()->where('is_active', true)->orderBy('kode')->get() : collect(),
            'sedangBerjalan' => $sedangBerjalan,
            'antrean' => $daftarQuery->paginate(15)->withQueryString(),
            'q' => $q,
            'status' => $status,
            'layananId' => $layananId,
        ]);
    }

    public function validasiForm()
    {
        $pegawai = $this->pegawai();
        $layananIds = $pegawai->jenisLayananIds();

        $tervalidasiHariIni = count($layananIds) > 0
            ? Antrean::with(['jenisLayanan', 'jadwal', 'peserta.user'])
                ->hariIni()
                ->whereIn('jenis_layanan_id', $layananIds)
                ->whereNotNull('divalidasi_at')
                ->latest('divalidasi_at')
                ->take(10)
                ->get()
            : collect();

        return view('pegawai.antrean.validasi', [
            'pegawai' => $pegawai,
            'tervalidasiHariIni' => $tervalidasiHariIni,
        ]);
    }

    public function validasiProses(Request $request, AntreanService $service)
    {
        $pegawai = $this->pegawai();
        $data = $request->validate(
            ['kode_qr' => ['required', 'string', 'max:64']],
            ['kode_qr.required' => 'Masukkan atau pindai kode QR terlebih dahulu.']
        );

        $antrean = $service->validasiQr($data['kode_qr'], $pegawai);
        $antrean->load(['jenisLayanan', 'jadwal', 'peserta.user']);

        return redirect()->route('pegawai.antrean.validasi')
            ->with('status', 'QR Code valid! Antrean '.$antrean->nomor_antrean.' telah dikonfirmasi hadir.')
            ->with('antrean_valid', [
                'id' => $antrean->id,
                'nomor_antrean' => $antrean->nomor_antrean,
                'nama' => $antrean->nama_pemilik,
                'layanan' => $antrean->jenisLayanan->nama,
                'sesi' => substr((string) $antrean->jadwal->jam_mulai, 0, 5).'–'.substr((string) $antrean->jadwal->jam_selesai, 0, 5).' WIB',
                'estimasi' => $antrean->estimasi_waktu ? '~'.substr((string) $antrean->estimasi_waktu, 0, 5).' WIB' : '-',
            ]);
    }

    public function create()
    {
        $pegawai = $this->pegawai();
        $layananIds = $pegawai->jenisLayananIds();

        $jadwalHariIni = count($layananIds) > 0
            ? JadwalLayanan::with('jenisLayanan')
                ->withCount(['antrean as terpakai_count' => fn ($q) => $q->where('status', '!=', 'dibatalkan')])
                ->whereDate('tanggal', today()->toDateString())
                ->whereIn('jenis_layanan_id', $layananIds)
                ->aktif()
                ->orderBy('jenis_layanan_id')
                ->orderBy('jam_mulai')
                ->get()
                ->map(function (JadwalLayanan $j) {
                    $sisa = max(0, (int) $j->kuota - (int) $j->terpakai_count);
                    $lewat = Carbon::parse($j->tanggal->toDateString().' '.$j->jam_selesai)->isPast();
                    $j->setAttribute('sisa_kuota_aktual', $sisa);
                    $j->setAttribute('sudah_lewat', $lewat);

                    return $j;
                })
            : collect();

        return view('pegawai.antrean.create', [
            'pegawai' => $pegawai,
            'jadwalHariIni' => $jadwalHariIni,
        ]);
    }

    public function store(StoreAntreanLangsungRequest $request, AntreanService $service)
    {
        $pegawai = $this->pegawai();
        $data = $request->validated();

        $jadwal = JadwalLayanan::findOrFail($data['jadwal_layanan_id']);
        $peserta = ! empty($data['nik_peserta'])
            ? Peserta::with('user')->where('nik', $data['nik_peserta'])->first()
            : null;

        $antrean = $service->reservasi(
            $jadwal,
            $request->user(),
            $peserta,
            'langsung',
            [
                'nama_pengunjung' => $peserta ? null : ($data['nama_pengunjung'] ?? null),
                'no_hp_pengunjung' => $peserta ? null : ($data['no_hp_pengunjung'] ?? null),
                'catatan' => $data['catatan'] ?? null,
            ],
            $pegawai
        );
        $antrean->load(['jenisLayanan', 'jadwal', 'peserta.user']);

        return redirect()->route('pegawai.antrean.create')
            ->with('status', 'Antrean langsung berhasil dibuat: '.$antrean->nomor_antrean)
            ->with('antrean_baru', [
                'nomor_antrean' => $antrean->nomor_antrean,
                'kode_qr' => $antrean->kode_qr,
                'nama' => $antrean->nama_pemilik,
                'layanan' => $antrean->jenisLayanan->nama,
                'sesi' => substr((string) $antrean->jadwal->jam_mulai, 0, 5).'–'.substr((string) $antrean->jadwal->jam_selesai, 0, 5).' WIB',
                'estimasi' => $antrean->estimasi_waktu ? '~'.substr((string) $antrean->estimasi_waktu, 0, 5).' WIB' : '-',
            ]);
    }

    public function panggil(int $id, AntreanService $service)
    {
        $antrean = Antrean::findOrFail($id);
        $service->panggil($antrean, $this->pegawai());

        return back()->with('status', 'Nomor antrean '.$antrean->nomor_antrean.' dipanggil.');
    }

    public function mulai(int $id, AntreanService $service)
    {
        $antrean = Antrean::findOrFail($id);
        $service->mulaiLayani($antrean, $this->pegawai());

        return back()->with('status', 'Pelayanan untuk antrean '.$antrean->nomor_antrean.' dimulai.');
    }

    public function selesai(Request $request, int $id, AntreanService $service)
    {
        $antrean = Antrean::findOrFail($id);
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:255']]);
        $service->selesaikan($antrean, $this->pegawai(), $data['catatan'] ?? null);

        return back()->with('status', 'Pelayanan antrean '.$antrean->nomor_antrean.' selesai.');
    }

    public function lewati(Request $request, int $id, AntreanService $service)
    {
        $antrean = Antrean::findOrFail($id);
        $data = $request->validate(['alasan' => ['nullable', 'string', 'max:255']]);
        $service->lewati($antrean, $this->pegawai(), $data['alasan'] ?? null);

        return back()->with('status', 'Antrean '.$antrean->nomor_antrean.' dilewati.');
    }

    private function pegawai(): Pegawai
    {
        $pegawai = auth()->user()->pegawai?->load('loket.jenisLayanan');
        abort_unless($pegawai, 403, 'Profil pegawai tidak ditemukan.');

        return $pegawai;
    }
}
