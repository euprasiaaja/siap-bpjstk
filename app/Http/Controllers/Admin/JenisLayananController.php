<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasUser;
use App\Models\JenisLayanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisLayananController extends Controller
{
    public function index()
    {
        $layanan = JenisLayanan::with('loket')->withCount(['jadwal', 'antrean'])->orderBy('kode')->get();

        return view('admin.layanan.index', compact('layanan'));
    }

    public function store(Request $request)
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);

        $data = $request->validate([
            'kode' => ['required', 'alpha', 'max:3', 'unique:jenis_layanan,kode'],
            'nama' => ['required', 'string', 'max:100', 'unique:jenis_layanan,nama'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'durasi_menit' => ['required', 'integer', 'between:5,120'],
        ], [
            'required' => ':attribute wajib diisi.',
            'kode.alpha' => 'Kode layanan hanya boleh berisi huruf (misal: A, B, C).',
            'kode.unique' => 'Kode layanan sudah digunakan.',
            'nama.unique' => 'Nama layanan sudah digunakan.',
            'durasi_menit.between' => 'Durasi estimasi harus antara 5 hingga 120 menit.',
        ]);

        $layanan = JenisLayanan::create([
            'kode' => $data['kode'],
            'nama' => trim($data['nama']),
            'deskripsi' => $data['deskripsi'] ?? null,
            'durasi_menit' => (int) $data['durasi_menit'],
            'is_active' => true,
        ]);

        AktivitasUser::catat('buat_layanan', 'Menambah jenis layanan '.$layanan->kode.' - '.$layanan->nama);

        return back()->with('status', 'Jenis layanan berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $layanan = JenisLayanan::findOrFail($id);
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);

        $data = $request->validate([
            'kode' => ['required', 'alpha', 'max:3', Rule::unique('jenis_layanan', 'kode')->ignore($layanan->id)],
            'nama' => ['required', 'string', 'max:100', Rule::unique('jenis_layanan', 'nama')->ignore($layanan->id)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'durasi_menit' => ['required', 'integer', 'between:5,120'],
        ], [
            'required' => ':attribute wajib diisi.',
            'kode.unique' => 'Kode layanan sudah digunakan.',
            'nama.unique' => 'Nama layanan sudah digunakan.',
        ]);

        $layanan->update([
            'kode' => $data['kode'],
            'nama' => trim($data['nama']),
            'deskripsi' => $data['deskripsi'] ?? null,
            'durasi_menit' => (int) $data['durasi_menit'],
        ]);

        AktivitasUser::catat('ubah_layanan', 'Mengubah jenis layanan '.$layanan->kode);

        return back()->with('status', 'Jenis layanan berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        $layanan = JenisLayanan::findOrFail($id);
        $baru = ! $layanan->is_active;
        $layanan->update(['is_active' => $baru]);

        AktivitasUser::catat('status_layanan', ($baru ? 'Mengaktifkan' : 'Menonaktifkan').' layanan '.$layanan->kode);

        return back()->with('status', 'Status jenis layanan diperbarui.');
    }
}
