<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePegawaiRequest;
use App\Http\Requests\Admin\UpdatePegawaiRequest;
use App\Models\AktivitasUser;
use App\Models\Loket;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pegawai::with(['user', 'loket.jenisLayanan'])
            ->withCount(['pengaduanDitugaskan', 'antreanDilayani'])
            ->latest('id');

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(fn ($w) => $w
                ->where('nip', 'like', "%{$q}%")
                ->orWhere('jabatan', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")));
        }

        $loketId = $request->query('loket_id');
        if ($loketId === 'belum') {
            $query->whereNull('loket_id');
        } elseif ($loketId) {
            $query->where('loket_id', (int) $loketId);
        }

        return view('admin.pegawai.index', [
            'pegawai' => $query->paginate(12)->withQueryString(),
            'loketList' => Loket::aktif()->orderBy('nama')->get(),
            'q' => $q,
            'loketId' => $loketId,
        ]);
    }

    public function create()
    {
        return view('admin.pegawai.form', [
            'pegawai' => null,
            'loketList' => Loket::aktif()->with('jenisLayanan')->orderBy('nama')->get(),
        ]);
    }

    public function store(StorePegawaiRequest $request)
    {
        $data = $request->validated();

        $pegawai = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_PEGAWAI,
                'is_active' => true,
            ]);

            return Pegawai::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'jabatan' => $data['jabatan'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
                'loket_id' => $data['loket_id'] ?: null,
            ]);
        });

        AktivitasUser::catat('buat_pegawai', 'Menambah pegawai '.$data['name'].' (NIP: '.$pegawai->nip.')');

        return redirect()->route('admin.pegawai.index')->with('status', 'Akun pegawai berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);

        return view('admin.pegawai.form', [
            'pegawai' => $pegawai,
            'loketList' => Loket::aktif()->with('jenisLayanan')->orderBy('nama')->get(),
        ]);
    }

    public function update(UpdatePegawaiRequest $request, int $id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);
        $data = $request->validated();

        DB::transaction(function () use ($pegawai, $data) {
            $userUpdate = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];
            if (! empty($data['password'])) {
                $userUpdate['password'] = $data['password'];
            }
            $pegawai->user->update($userUpdate);

            $pegawai->update([
                'nip' => $data['nip'],
                'jabatan' => $data['jabatan'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
                'loket_id' => $data['loket_id'] ?: null,
            ]);
        });

        AktivitasUser::catat('ubah_pegawai', 'Memperbarui data/penempatan loket pegawai '.$pegawai->user->name);

        return redirect()->route('admin.pegawai.index')->with('status', 'Data pegawai berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        $pegawai = Pegawai::with('user')->findOrFail($id);
        $baru = ! $pegawai->user->is_active;
        $pegawai->user->update(['is_active' => $baru]);

        AktivitasUser::catat(
            'status_pegawai',
            ($baru ? 'Mengaktifkan' : 'Menonaktifkan').' pegawai '.$pegawai->user->email
        );

        return back()->with('status', 'Akun pegawai berhasil '.($baru ? 'diaktifkan' : 'dinonaktifkan').'.');
    }
}
