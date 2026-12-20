<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveLoketRequest;
use App\Models\AktivitasUser;
use App\Models\JenisLayanan;
use App\Models\Loket;
use Illuminate\Support\Facades\DB;

class LoketController extends Controller
{
    public function index()
    {
        return view('admin.loket.index', [
            'loketList' => Loket::with(['jenisLayanan', 'pegawai.user'])->orderBy('nama')->get(),
            'layananList' => JenisLayanan::aktif()->orderBy('kode')->get(),
        ]);
    }

    public function store(SaveLoketRequest $request)
    {
        $data = $request->validated();

        $loket = DB::transaction(function () use ($data) {
            $loket = Loket::create([
                'nama' => trim($data['nama']),
                'keterangan' => $data['keterangan'] ?? null,
                'is_active' => true,
            ]);
            $loket->jenisLayanan()->sync($data['jenis_layanan'] ?? []);

            return $loket;
        });

        AktivitasUser::catat('buat_loket', 'Menambah loket '.$loket->nama);

        return back()->with('status', 'Loket '.$loket->nama.' berhasil ditambahkan.');
    }

    public function update(SaveLoketRequest $request, int $id)
    {
        $loket = Loket::findOrFail($id);
        $data = $request->validated();

        DB::transaction(function () use ($loket, $data) {
            $loket->update([
                'nama' => trim($data['nama']),
                'keterangan' => $data['keterangan'] ?? null,
            ]);
            $loket->jenisLayanan()->sync($data['jenis_layanan'] ?? []);
        });

        AktivitasUser::catat('ubah_loket', 'Memperbarui loket '.$loket->nama);

        return back()->with('status', 'Loket '.$loket->nama.' berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        $loket = Loket::findOrFail($id);
        $baru = ! $loket->is_active;
        $loket->update(['is_active' => $baru]);

        AktivitasUser::catat('status_loket', ($baru ? 'Mengaktifkan' : 'Menonaktifkan').' '.$loket->nama);

        return back()->with('status', $loket->nama.' berhasil '.($baru ? 'diaktifkan' : 'dinonaktifkan').'.');
    }
}
