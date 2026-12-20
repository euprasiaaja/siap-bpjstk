<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StoreAntreanRequest;
use App\Models\AktivitasUser;
use App\Models\Antrean;
use App\Models\JadwalLayanan;
use App\Models\JenisLayanan;
use App\Models\Pengaturan;
use App\Models\Penilaian;
use App\Models\Peserta;
use App\Services\AntreanService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AntreanController extends Controller
{
    public function index(Request $request)
    {
        return $this->daftar($request, 'semua');
    }

    public function riwayat(Request $request)
    {
        return $this->daftar($request, 'riwayat');
    }

    private function daftar(Request $request, string $mode)
    {
        $peserta = $this->peserta();

        $query = Antrean::with(['jenisLayanan', 'jadwal'])
            ->where('peserta_id', $peserta->id)
            ->orderByDesc('tanggal_kunjungan')
            ->latest('id');

        if ($mode === 'riwayat') {
            $query->whereIn('status', ['selesai', 'dilewati', 'dibatalkan']);
        }

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(fn ($w) => $w
                ->where('nomor_antrean', 'like', "%{$q}%")
                ->orWhereHas('jenisLayanan', fn ($jl) => $jl->where('nama', 'like', "%{$q}%")));
        }

        $status = $request->query('status');
        if ($status && array_key_exists($status, Antrean::STATUS)) {
            $query->where('status', $status);
        }

        $antreanAktif = $mode === 'semua'
            ? Antrean::with(['jenisLayanan', 'jadwal'])
                ->where('peserta_id', $peserta->id)
                ->aktif()
                ->orderBy('tanggal_kunjungan')
                ->latest('id')
                ->first()
            : null;

        return view('peserta.antrean.index', [
            'antrean' => $query->paginate(10)->withQueryString(),
            'antreanAktif' => $antreanAktif,
            'mode' => $mode,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function create(Request $request, AntreanService $service)
    {
        $layanan = JenisLayanan::aktif()->orderBy('kode')->get();
        $jarakHari = max(1, (int) Pengaturan::ambil('jarak_pesan_antrean_hari', 14));
        $batasTanggal = today()->addDays($jarakHari)->toDateString();

        $tanggalTersedia = JadwalLayanan::aktif()
            ->whereDate('tanggal', '>=', today()->toDateString())
            ->whereDate('tanggal', '<=', $batasTanggal)
            ->orderBy('tanggal')
            ->distinct()
            ->pluck('tanggal')
            ->map(fn ($t) => $t->toDateString())
            ->unique()
            ->values();

        $layananPilihan = old('jenis_layanan_id', $request->query('layanan', $layanan->first()?->id));
        $tanggalPilihan = old(
            'tanggal_kunjungan',
            $request->query('tanggal', $tanggalTersedia->first() ?? today()->toDateString())
        );

        $jadwalAwal = ($layananPilihan && $tanggalPilihan)
            ? $service->jadwalTersedia((int) $layananPilihan, (string) $tanggalPilihan)
            : collect();

        return view('peserta.antrean.create', [
            'layanan' => $layanan,
            'layananPilihan' => $layananPilihan,
            'tanggalPilihan' => $tanggalPilihan,
            'tanggalMin' => today()->toDateString(),
            'tanggalMax' => $batasTanggal,
            'tanggalTersedia' => $tanggalTersedia,
            'jadwalAwal' => $jadwalAwal,
            'jarakHari' => $jarakHari,
            'maksPerHari' => max(1, (int) Pengaturan::ambil('maks_reservasi_aktif_per_hari', 1)),
            'batasBatalJam' => max(0, (int) Pengaturan::ambil('batas_pembatalan_jam', 2)),
            'toleransiMenit' => max(0, (int) Pengaturan::ambil('toleransi_terlambat_menit', 15)),
        ]);
    }

    public function jadwal(Request $request, AntreanService $service)
    {
        $jarakHari = max(1, (int) Pengaturan::ambil('jarak_pesan_antrean_hari', 14));
        $batasTanggal = today()->addDays($jarakHari)->toDateString();

        $data = $request->validate([
            'jenis_layanan_id' => ['required', 'integer', 'exists:jenis_layanan,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.$batasTanggal],
        ]);

        return response()->json([
            'jadwal' => $service->jadwalTersedia((int) $data['jenis_layanan_id'], $data['tanggal']),
        ]);
    }

    public function store(StoreAntreanRequest $request, AntreanService $service)
    {
        $peserta = $this->peserta();
        $data = $request->validated();

        $jadwal = JadwalLayanan::findOrFail($data['jadwal_layanan_id']);

        if ((int) $jadwal->jenis_layanan_id !== (int) $data['jenis_layanan_id']
            || $jadwal->tanggal->toDateString() !== $data['tanggal_kunjungan']) {
            throw ValidationException::withMessages([
                'jadwal_layanan_id' => 'Jadwal tidak sesuai dengan jenis layanan atau tanggal kunjungan yang dipilih.',
            ]);
        }

        $antrean = $service->reservasi(
            $jadwal,
            $request->user(),
            $peserta,
            'online',
            ['catatan' => $data['catatan'] ?? null]
        );

        return redirect()->route('peserta.antrean.show', $antrean->id)
            ->with('status', 'Reservasi antrean berhasil. Nomor antrean Anda: '.$antrean->nomor_antrean);
    }

    public function show(int $id, AntreanService $service)
    {
        $antrean = $this->milik($id);
        $antrean->load(['jenisLayanan', 'jadwal', 'loket', 'pegawai.user', 'pegawai.loket', 'riwayat.user', 'penilaian']);

        $qrSvg = (string) QrCode::size(200)->margin(1)->color(15, 42, 92)->generate($antrean->kode_qr);

        return view('peserta.antrean.show', [
            'antrean' => $antrean,
            'qrSvg' => $qrSvg,
            'bisaDibatalkan' => $service->bisaDibatalkanPeserta($antrean),
            'batasBatalJam' => max(0, (int) Pengaturan::ambil('batas_pembatalan_jam', 2)),
            'toleransiMenit' => max(0, (int) Pengaturan::ambil('toleransi_terlambat_menit', 15)),
        ]);
    }

    public function qr(int $id)
    {
        $antrean = $this->milik($id);
        $svg = (string) QrCode::size(320)->margin(2)->color(15, 42, 92)->generate($antrean->kode_qr);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="tiket-'.$antrean->nomor_antrean.'.svg"',
        ]);
    }

    public function batal(Request $request, int $id, AntreanService $service)
    {
        $antrean = $this->milik($id);

        $data = $request->validate(
            ['alasan' => ['nullable', 'string', 'max:200']],
            ['alasan.max' => 'Alasan pembatalan maksimal :max karakter.']
        );

        $service->batalkan($antrean, $request->user(), $data['alasan'] ?? null);

        return redirect()->route('peserta.antrean.show', $antrean->id)
            ->with('status', 'Reservasi antrean berhasil dibatalkan.');
    }

    public function nilai(Request $request, int $id)
    {
        $antrean = $this->milik($id);
        abort_unless($antrean->status === 'selesai', 403, 'Penilaian hanya dapat diberikan setelah pelayanan selesai.');

        $data = $request->validate(
            ['rating' => ['required', 'integer', 'between:1,5'], 'komentar' => ['nullable', 'string', 'max:500']],
            [
                'rating.required' => 'Pilih nilai 1 sampai 5.',
                'rating.between' => 'Nilai harus antara 1 sampai 5.',
                'komentar.max' => 'Komentar maksimal :max karakter.',
            ]
        );

        Penilaian::firstOrCreate(
            ['antrean_id' => $antrean->id],
            [
                'peserta_id' => $antrean->peserta_id,
                'rating' => $data['rating'],
                'komentar' => $data['komentar'] ?? null,
            ]
        );

        AktivitasUser::catat('nilai_antrean', 'Menilai antrean '.$antrean->nomor_antrean);

        return back()->with('status', 'Terima kasih atas penilaian Anda.');
    }

    private function peserta(): Peserta
    {
        $peserta = auth()->user()->peserta;
        abort_unless($peserta, 403, 'Profil peserta tidak ditemukan.');

        return $peserta;
    }

    private function milik(int $id): Antrean
    {
        return Antrean::where('peserta_id', $this->peserta()->id)->findOrFail($id);
    }
}
