<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasUser;
use App\Models\JadwalLayanan;
use App\Models\JadwalOperasional;
use App\Models\JenisLayanan;
use App\Models\TemplateSesiJadwal;
use App\Services\JadwalLayananService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class JadwalLayananController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalLayanan::with('jenisLayanan')
            ->withCount(['antrean as terpakai_count' => fn ($q) => $q->where('status', '!=', 'dibatalkan')])
            ->orderBy('tanggal')
            ->orderBy('jam_mulai');

        $layananId = $request->query('jenis_layanan_id');
        if ($layananId) {
            $query->where('jenis_layanan_id', (int) $layananId);
        }

        $tanggal = $request->query('tanggal');
        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        } else {
            $query->whereDate('tanggal', '>=', today()->toDateString());
        }

        $status = $request->query('status');
        if ($status === 'aktif' || $status === 'nonaktif') {
            $query->where('is_active', $status === 'aktif');
        }

        return view('admin.jadwal.index', [
            'jadwal' => $query->paginate(15)->withQueryString(),
            'layananList' => JenisLayanan::orderBy('kode')->get(),
            'layananId' => $layananId,
            'tanggal' => $tanggal,
            'status' => $status,
        ]);
    }

    public function konfigurasi()
    {
        return view('admin.jadwal.konfigurasi', [
            'hariOperasional' => JadwalOperasional::orderBy('hari_ke')->get(),
            'templateReguler' => TemplateSesiJadwal::with('jenisLayanan')
                ->where('tipe_hari', TemplateSesiJadwal::TIPE_REGULER)
                ->orderBy('jenis_layanan_id')
                ->orderBy('jam_mulai')
                ->get(),
            'templateJumat' => TemplateSesiJadwal::with('jenisLayanan')
                ->where('tipe_hari', TemplateSesiJadwal::TIPE_JUMAT)
                ->orderBy('jenis_layanan_id')
                ->orderBy('jam_mulai')
                ->get(),
            'layananList' => JenisLayanan::aktif()->orderBy('kode')->get(),
        ]);
    }

    public function operasional(Request $request, JadwalLayananService $service)
    {
        $data = $request->validate([
            'hari_operasional' => ['nullable', 'array'],
            'hari_operasional.*' => ['integer', 'between:1,7'],
        ]);

        $hariAktif = array_map('intval', $data['hari_operasional'] ?? []);
        $service->simpanHariOperasional($hariAktif, $request->user()->id);

        return back()->with('status', 'Konfigurasi hari operasional berhasil disimpan.');
    }

    public function storeTemplate(Request $request, JadwalLayananService $service)
    {
        $data = $this->validasiTemplate($request);
        $service->simpanTemplateSesi($data, $request->user()->id);

        return back()->with('status', 'Template sesi berhasil ditambahkan.');
    }

    public function updateTemplate(Request $request, int $id, JadwalLayananService $service)
    {
        $template = TemplateSesiJadwal::findOrFail($id);
        $data = $this->validasiTemplate($request);
        $service->ubahTemplateSesi($template, $data, $request->user()->id);

        return back()->with('status', 'Template sesi berhasil diperbarui.');
    }

    public function destroyTemplate(int $id)
    {
        $template = TemplateSesiJadwal::findOrFail($id);
        $nama = $template->nama_sesi;
        $template->delete();

        AktivitasUser::catat('hapus_template_sesi', 'Menghapus template sesi '.$nama);

        return back()->with('status', 'Template sesi berhasil dihapus.');
    }

    public function generate(Request $request, JadwalLayananService $service)
    {
        $data = $request->validate([
            'jenis_layanan_id' => ['required', 'string'], // ID layanan atau 'semua'
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'required' => ':attribute wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai minimal hari ini.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai minimal sama dengan tanggal mulai.',
        ]);

        $mulai = Carbon::parse($data['tanggal_mulai']);
        $selesai = Carbon::parse($data['tanggal_selesai']);

        $targetLayanan = $data['jenis_layanan_id'] === 'semua'
            ? JenisLayanan::aktif()->get()
            : collect([JenisLayanan::aktif()->findOrFail((int) $data['jenis_layanan_id'])]);

        $totalDibuat = 0;
        $totalDilewati = 0;

        foreach ($targetLayanan as $layanan) {
            $hasil = $service->generateMassal($layanan, $mulai, $selesai, [], $request->user()->id);
            $totalDibuat += $hasil['dibuat'];
            $totalDilewati += $hasil['dilewati'];
        }

        return redirect()->route('admin.jadwal.index')
            ->with('status', "Generate massal selesai: {$totalDibuat} jadwal dibuat, {$totalDilewati} jadwal dilewati (sudah ada/bentrok/sesi kosong).");
    }

    public function store(Request $request, JadwalLayananService $service)
    {
        $data = $request->validate([
            'jenis_layanan_id' => ['required', Rule::exists('jenis_layanan', 'id')],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'nama_sesi' => ['nullable', 'string', 'max:50'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'kuota' => ['required', 'integer', 'between:1,500'],
        ], [
            'required' => ':attribute wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal jadwal minimal hari ini.',
            'jam_mulai.date_format' => 'Format jam mulai harus JJ:MM.',
            'jam_selesai.date_format' => 'Format jam selesai harus JJ:MM.',
            'kuota.between' => 'Kuota harus antara 1 sampai 500.',
        ]);

        $service->simpanJadwal($data, $request->user()->id);

        return back()->with('status', 'Jadwal layanan berhasil ditambahkan.');
    }

    public function update(Request $request, int $id, JadwalLayananService $service)
    {
        $jadwal = JadwalLayanan::findOrFail($id);

        $data = $request->validate([
            'nama_sesi' => ['nullable', 'string', 'max:50'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'kuota' => ['required', 'integer', 'between:1,500'],
        ], [
            'required' => ':attribute wajib diisi.',
            'kuota.between' => 'Kuota harus antara 1 sampai 500.',
        ]);

        $service->ubahJadwal($jadwal, $data, $request->user()->id);

        return back()->with('status', 'Jadwal layanan berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, int $id, JadwalLayananService $service)
    {
        $jadwal = JadwalLayanan::findOrFail($id);
        $service->ubahStatus($jadwal, ! $jadwal->is_active, $request->user()->id);

        return back()->with('status', 'Status jadwal berhasil '.($jadwal->fresh()->is_active ? 'diaktifkan' : 'dinonaktifkan').'.');
    }

    private function validasiTemplate(Request $request): array
    {
        return $request->validate([
            'jenis_layanan_id' => ['nullable', Rule::exists('jenis_layanan', 'id')],
            'tipe_hari' => ['required', Rule::in([TemplateSesiJadwal::TIPE_REGULER, TemplateSesiJadwal::TIPE_JUMAT])],
            'nama_sesi' => ['required', 'string', 'max:50'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'kuota_default' => ['required', 'integer', 'between:1,500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'required' => ':attribute wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai harus JJ:MM.',
            'jam_selesai.date_format' => 'Format jam selesai harus JJ:MM.',
        ]);
    }
}
