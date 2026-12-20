<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pegawai\StorePengaduanLangsungRequest;
use App\Models\KategoriPengaduan;
use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Models\Pengaturan;
use App\Models\Peserta;
use App\Services\PengaduanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $pegawai = $this->pegawai();

        $query = Pengaduan::with(['kategori', 'peserta.user'])
            ->where('pegawai_id', $pegawai->id)
            ->latest();

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(fn ($w) => $w
                ->where('nomor_tiket', 'like', "%{$q}%")
                ->orWhere('judul', 'like', "%{$q}%")
                ->orWhere('nama_pelapor', 'like', "%{$q}%")
                ->orWhereHas('peserta.user', fn ($u) => $u->where('name', 'like', "%{$q}%")));
        }

        $status = $request->query('status');
        if ($status && array_key_exists($status, Pengaduan::STATUS)) {
            $query->where('status', $status);
        }

        return view('pegawai.pengaduan.index', [
            'pengaduan' => $query->paginate(12)->withQueryString(),
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function show(int $id)
    {
        $pengaduan = $this->milikTugas($id);
        $pengaduan->load(['kategori', 'peserta.user', 'lampiran', 'tanggapan.user', 'riwayat.user', 'penilaian']);

        return view('pegawai.pengaduan.show', compact('pengaduan'));
    }

    public function tanggapi(Request $request, int $id, PengaduanService $service)
    {
        $pegawai = $this->pegawai();
        $pengaduan = $this->milikTugas($id);

        $data = $request->validate([
            'isi' => ['required', 'string', 'min:3', 'max:2000'],
            'status' => ['required', Rule::in(['diproses', 'menunggu_peserta', 'selesai'])],
        ], [
            'isi.required' => 'Tanggapan wajib diisi.',
            'isi.min' => 'Tanggapan minimal :min karakter.',
            'status.in' => 'Status yang dipilih tidak sesuai kewenangan pegawai.',
        ]);

        $service->tanggapiPegawai($pengaduan, $pegawai, $data['isi'], $data['status']);

        return back()->with('status', 'Tanggapan dan pembaruan status berhasil disimpan.');
    }

    public function lampiran(int $id, int $lampiranId)
    {
        $pengaduan = $this->milikTugas($id);
        $lampiran = $pengaduan->lampiran()->findOrFail($lampiranId);

        abort_unless(Storage::disk('local')->exists($lampiran->path), 404);

        return Storage::disk('local')->download($lampiran->path, $lampiran->nama_asli);
    }

    public function create()
    {
        return view('pegawai.pengaduan.create', [
            'kategori' => KategoriPengaduan::aktif()->orderBy('nama')->get(),
            'maksLampiran' => (int) Pengaturan::ambil('maks_lampiran', 3),
            'maksUkuranMb' => round(((int) Pengaturan::ambil('maks_ukuran_lampiran_kb', 2048)) / 1024, 1),
        ]);
    }

    public function store(StorePengaduanLangsungRequest $request, PengaduanService $service)
    {
        $data = $request->validated();
        $peserta = ! empty($data['nik_peserta'])
            ? Peserta::with('user')->where('nik', $data['nik_peserta'])->first()
            : null;

        $payload = [
            'kategori_id' => $data['kategori_id'],
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'nama_pelapor' => $peserta ? null : ($data['nama_pelapor'] ?? null),
            'no_hp_pelapor' => $peserta ? null : ($data['no_hp_pelapor'] ?? null),
        ];

        $pengaduan = $service->buat(
            $payload,
            $request->file('lampiran', []),
            $request->user(),
            $peserta,
            'langsung'
        );

        return redirect()->route('pegawai.pengaduan.create')
            ->with('status', 'Pengaduan langsung berhasil dicatat dengan nomor tiket '.$pengaduan->nomor_tiket.' (menunggu verifikasi & penugasan Admin).')
            ->with('tiket_baru', [
                'nomor_tiket' => $pengaduan->nomor_tiket,
                'judul' => $pengaduan->judul,
                'pelapor' => $pengaduan->nama_pemohon,
            ]);
    }

    private function pegawai(): Pegawai
    {
        $pegawai = auth()->user()->pegawai;
        abort_unless($pegawai, 403, 'Profil pegawai tidak ditemukan.');

        return $pegawai;
    }

    private function milikTugas(int $id): Pengaduan
    {
        $pegawai = $this->pegawai();
        $pengaduan = Pengaduan::findOrFail($id);

        abort_unless(
            (int) $pengaduan->pegawai_id === (int) $pegawai->id,
            403,
            'Anda hanya dapat mengakses pengaduan yang ditugaskan kepada Anda.'
        );

        return $pengaduan;
    }
}
