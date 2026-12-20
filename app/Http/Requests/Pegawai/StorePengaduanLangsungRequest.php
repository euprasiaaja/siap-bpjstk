<?php

namespace App\Http\Requests\Pegawai;

use App\Models\Pengaturan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengaduanLangsungRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPegawai() ?? false;
    }

    public function rules(): array
    {
        $maks = (int) Pengaturan::ambil('maks_lampiran', 3);
        $kb = (int) Pengaturan::ambil('maks_ukuran_lampiran_kb', 2048);

        return [
            'nik_peserta' => ['nullable', 'digits:16', Rule::exists('peserta', 'nik')],
            'nama_pelapor' => ['required_without:nik_peserta', 'nullable', 'string', 'max:150'],
            'no_hp_pelapor' => ['required_without:nik_peserta', 'nullable', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'kategori_id' => ['required', Rule::exists('kategori_pengaduan', 'id')->where('is_active', true)],
            'judul' => ['required', 'string', 'min:5', 'max:200'],
            'deskripsi' => ['required', 'string', 'min:20', 'max:5000'],
            'lampiran' => ['nullable', 'array', 'max:'.$maks],
            'lampiran.*' => [
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'mimetypes:image/jpeg,image/png,application/pdf',
                'max:'.$kb,
            ],
        ];
    }

    public function messages(): array
    {
        $maks = (int) Pengaturan::ambil('maks_lampiran', 3);
        $mb = round(((int) Pengaturan::ambil('maks_ukuran_lampiran_kb', 2048)) / 1024, 1);

        return [
            'required' => ':attribute wajib diisi.',
            'required_without' => ':attribute wajib diisi jika NIK peserta terdaftar tidak diisi.',
            'nik_peserta.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik_peserta.exists' => 'NIK tidak ditemukan pada data peserta terdaftar. Kosongkan NIK dan isi nama serta nomor HP pelapor.',
            'no_hp_pelapor.regex' => 'Nomor HP pelapor tidak valid.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'judul.min' => 'Judul minimal :min karakter.',
            'deskripsi.min' => 'Deskripsi minimal :min karakter.',
            'lampiran.max' => "Maksimal {$maks} lampiran.",
            'lampiran.*.mimes' => 'Lampiran harus berformat JPG, PNG, atau PDF.',
            'lampiran.*.max' => "Ukuran tiap lampiran maksimal {$mb} MB.",
        ];
    }

    public function attributes(): array
    {
        return [
            'nik_peserta' => 'NIK peserta',
            'nama_pelapor' => 'Nama pelapor',
            'no_hp_pelapor' => 'Nomor HP pelapor',
            'kategori_id' => 'Kategori',
            'judul' => 'Judul',
            'deskripsi' => 'Deskripsi',
        ];
    }
}
