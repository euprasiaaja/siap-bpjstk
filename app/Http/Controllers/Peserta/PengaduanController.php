<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StorePengaduanRequest;
use App\Models\AktivitasUser;
use App\Models\KategoriPengaduan;
use App\Models\Notifikasi;
use App\Models\Pengaduan;
use App\Models\Penilaian;
use App\Models\RiwayatPengaduan;
use App\Models\Tanggapan;
use App\Services\PengaduanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    /** Semua pengaduan milik peserta, dengan pencarian dan filter status. */
    public function index(Request $request)
    {
        return $this->daftar($request, 'semua');
    }

    /** Riwayat: hanya pengaduan yang sudah selesai atau ditolak. */
    public function riwayat(Request $request)
    {
        return $this->daftar($request, 'riwayat');
    }

    private function daftar(Request $request, string $mode)
    {
        $peserta = $this->peserta();

        $query = Pengaduan::with('kategori')->where('peserta_id', $peserta->id)->latest();

        if ($mode === 'riwayat') {
            $query->whereIn('status', ['selesai', 'ditolak']);
        }

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(fn ($w) => $w->where('nomor_tiket', 'like', "%{$q}%")->orWhere('judul', 'like', "%{$q}%"));
        }

        $status = $request->query('status');
        if ($status && array_key_exists($status, Pengaduan::STATUS)) {
            $query->where('status', $status);
        }

        return view('peserta.pengaduan.index', [
            'pengaduan' => $query->paginate(10)->withQueryString(),
            'mode' => $mode,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function create()
    {
        return view('peserta.pengaduan.create', [
            'kategori' => KategoriPengaduan::aktif()->orderBy('nama')->get(),
            'maksLampiran' => (int) \App\Models\Pengaturan::ambil('maks_lampiran', 3),
            'maksUkuranMb' => round(((int) \App\Models\Pengaturan::ambil('maks_ukuran_lampiran_kb', 2048)) / 1024, 1),
        ]);
    }

    public function store(StorePengaduanRequest $request, PengaduanService $service)
    {
        $peserta = $this->peserta();

        $pengaduan = $service->buat(
            $request->safe()->only(['kategori_id', 'judul', 'deskripsi']),
            $request->file('lampiran', []),
            $request->user(),
            $peserta,
            'online'
        );

        return redirect()->route('peserta.pengaduan.show', $pengaduan->id)
            ->with('status', 'Pengaduan terkirim. Nomor tiket Anda: '.$pengaduan->nomor_tiket);
    }

    public function show(int $id)
    {
        $pengaduan = $this->milik($id);
        $pengaduan->load(['kategori', 'lampiran', 'tanggapan.user', 'riwayat', 'penilaian']);

        return view('peserta.pengaduan.show', compact('pengaduan'));
    }

    /** Tracking: peserta memasukkan nomor tiket miliknya sendiri. */
    public function lacak(Request $request)
    {
        $peserta = $this->peserta();
        $hasil = null;
        $dicari = false;

        if ($request->filled('nomor')) {
            $request->validate(['nomor' => ['string', 'max:30']]);
            $nomor = strtoupper(trim((string) $request->query('nomor')));

            $hasil = Pengaduan::with(['kategori', 'riwayat'])
                ->where('peserta_id', $peserta->id)
                ->where('nomor_tiket', $nomor)
                ->first();
            $dicari = true;
        }

        return view('peserta.pengaduan.lacak', ['hasil' => $hasil, 'dicari' => $dicari, 'nomor' => $request->query('nomor')]);
    }

    /** Peserta membalas ketika petugas menunggu informasi darinya. */
    public function balas(Request $request, int $id)
    {
        $pengaduan = $this->milik($id);

        $data = $request->validate(
            ['isi' => ['required', 'string', 'min:3', 'max:2000']],
            ['isi.required' => 'Balasan wajib diisi.', 'isi.min' => 'Balasan minimal :min karakter.', 'isi.max' => 'Balasan maksimal :max karakter.']
        );

        $berhasil = DB::transaction(function () use ($pengaduan, $data, $request) {
            $terkini = Pengaduan::lockForUpdate()->find($pengaduan->id);
            if ($terkini->status !== 'menunggu_peserta') {
                return false;
            }

            Tanggapan::create(['pengaduan_id' => $terkini->id, 'user_id' => $request->user()->id, 'isi' => $data['isi']]);

            $terkini->update(['status' => 'diproses']);
            RiwayatPengaduan::create([
                'pengaduan_id' => $terkini->id,
                'user_id' => $request->user()->id,
                'status_lama' => 'menunggu_peserta',
                'status_baru' => 'diproses',
                'keterangan' => 'Peserta memberikan balasan',
            ]);

            if ($terkini->pegawai?->user_id) {
                Notifikasi::create([
                    'user_id' => $terkini->pegawai->user_id,
                    'judul' => 'Balasan peserta',
                    'pesan' => 'Peserta membalas pengaduan '.$terkini->nomor_tiket.'.',
                    'tipe' => 'pengaduan',
                    'url' => \Illuminate\Support\Facades\Route::has('pegawai.pengaduan.show')
                        ? route('pegawai.pengaduan.show', $terkini->id, false)
                        : null,
                ]);
            }

            return true;
        });

        if (! $berhasil) {
            return back()->withErrors(['isi' => 'Pengaduan ini sedang tidak menunggu balasan Anda.']);
        }

        AktivitasUser::catat('balas_pengaduan', 'Membalas pengaduan '.$pengaduan->nomor_tiket);

        return back()->with('status', 'Balasan terkirim.');
    }

    /** Penilaian layanan setelah pengaduan selesai (sekali per pengaduan). */
    public function nilai(Request $request, int $id)
    {
        $pengaduan = $this->milik($id);
        abort_unless($pengaduan->status === 'selesai', 403, 'Penilaian hanya dapat diberikan setelah pengaduan selesai.');

        $data = $request->validate(
            ['rating' => ['required', 'integer', 'between:1,5'], 'komentar' => ['nullable', 'string', 'max:500']],
            ['rating.required' => 'Pilih nilai 1 sampai 5.', 'rating.between' => 'Nilai harus antara 1 sampai 5.', 'komentar.max' => 'Komentar maksimal :max karakter.']
        );

        Penilaian::firstOrCreate(
            ['pengaduan_id' => $pengaduan->id],
            ['peserta_id' => $pengaduan->peserta_id, 'rating' => $data['rating'], 'komentar' => $data['komentar'] ?? null]
        );

        AktivitasUser::catat('nilai_pengaduan', 'Menilai pengaduan '.$pengaduan->nomor_tiket);

        return back()->with('status', 'Terima kasih atas penilaian Anda.');
    }

    public function lampiran(int $id, int $lampiranId)
    {
        $pengaduan = $this->milik($id);
        $lampiran = $pengaduan->lampiran()->findOrFail($lampiranId);

        abort_unless(Storage::disk('local')->exists($lampiran->path), 404);

        return Storage::disk('local')->download($lampiran->path, $lampiran->nama_asli);
    }

    private function peserta()
    {
        $peserta = auth()->user()->peserta;
        abort_unless($peserta, 403, 'Profil peserta tidak ditemukan.');

        return $peserta;
    }

    /** Selalu dibatasi ke pemilik: pengaduan peserta lain menghasilkan 404. */
    private function milik(int $id): Pengaduan
    {
        return Pengaduan::where('peserta_id', $this->peserta()->id)->findOrFail($id);
    }
}