<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasUser;
use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriPengaduanController extends Controller
{
    public function index()
    {
        $kategori = KategoriPengaduan::withCount('pengaduan')->orderBy('nama')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kategori_pengaduan,nama'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
            'nama.max' => 'Nama kategori maksimal :max karakter.',
        ]);

        $kategori = KategoriPengaduan::create([
            'nama' => trim($data['nama']),
            'deskripsi' => $data['deskripsi'] ?? null,
            'is_active' => true,
        ]);

        AktivitasUser::catat('buat_kategori', 'Menambah kategori '.$kategori->nama);

        return back()->with('status', 'Kategori pengaduan berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $kategori = KategoriPengaduan::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_pengaduan', 'nama')->ignore($kategori->id)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        $kategori->update([
            'nama' => trim($data['nama']),
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        AktivitasUser::catat('ubah_kategori', 'Mengubah kategori '.$kategori->nama);

        return back()->with('status', 'Kategori pengaduan berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        $kategori = KategoriPengaduan::findOrFail($id);
        $baru = ! $kategori->is_active;
        $kategori->update(['is_active' => $baru]);

        AktivitasUser::catat('status_kategori', ($baru ? 'Mengaktifkan' : 'Menonaktifkan').' kategori '.$kategori->nama);

        return back()->with('status', 'Status kategori diperbarui.');
    }
}
