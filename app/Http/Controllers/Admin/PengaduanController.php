<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengaduan;
use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Services\PengaduanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with(['kategori', 'peserta.user', 'pegawai.user'])->latest();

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

        $kategoriId = $request->query('kategori_id');
        if ($kategoriId) {
            $query->where('kategori_id', (int) $kategoriId);
        }

        $sumber = $request->query('sumber');
        if ($sumber && in_array($sumber, ['online', 'langsung'], true)) {
            $query->where('sumber', $sumber);
        }

        return view('admin.pengaduan.index', [
            'pengaduan' => $query->paginate(12)->withQueryString(),
            'kategoriList' => KategoriPengaduan::orderBy('nama')->get(),
            'q' => $q,
            'status' => $status,
            'kategoriId' => $kategoriId,
            'sumber' => $sumber,
        ]);
    }

    public function show(int $id)
    {
        $pengaduan = Pengaduan::with([
            'peserta.user',
            'kategori',
            'pegawai.user',
            'pegawai.loket',
            'verifikator',
            'pembuat',
            'lampiran',
            'tanggapan.user',
            'riwayat.user',
            'penilaian',
        ])->findOrFail($id);

        $pegawaiList = Pegawai::with(['user', 'loket'])
            ->whereHas('user', fn ($u) => $u->where('is_active', true)->where('role', 'pegawai'))
            ->orderBy('id')
            ->get();

        return view('admin.pengaduan.show', compact('pengaduan', 'pegawaiList'));
    }

    public function verifikasi(Request $request, int $id, PengaduanService $service)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $data = $request->validate(['keterangan' => ['nullable', 'string', 'max:200']]);

        $service->tandaiMenungguVerifikasi($pengaduan, $request->user(), $data['keterangan'] ?? null);

        return back()->with('status', 'Pengaduan ditandai Menunggu Verifikasi.');
    }

    public function tugaskan(Request $request, int $id, PengaduanService $service)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $data = $request->validate([
            'pegawai_id' => ['required', Rule::exists('pegawai', 'id')],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'pegawai_id.required' => 'Pilih pegawai yang akan menangani pengaduan.',
            'pegawai_id.exists' => 'Pegawai yang dipilih tidak valid.',
        ]);

        $pegawai = Pegawai::findOrFail($data['pegawai_id']);
        $service->verifikasiDanTugaskan($pengaduan, $request->user(), $pegawai, $data['catatan'] ?? null);

        return back()->with('status', 'Pengaduan disetujui dan ditugaskan ke '.$pegawai->user->name.'.');
    }

    public function tolak(Request $request, int $id, PengaduanService $service)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $data = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min' => 'Alasan penolakan minimal :min karakter.',
        ]);

        $service->tolak($pengaduan, $request->user(), $data['alasan_penolakan']);

        return back()->with('status', 'Pengaduan berhasil ditolak.');
    }

    public function lampiran(int $id, int $lampiranId)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $lampiran = $pengaduan->lampiran()->findOrFail($lampiranId);

        abort_unless(Storage::disk('local')->exists($lampiran->path), 404);

        return Storage::disk('local')->download($lampiran->path, $lampiran->nama_asli);
    }
}
