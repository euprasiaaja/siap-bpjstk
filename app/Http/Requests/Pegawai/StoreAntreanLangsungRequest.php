<?php

namespace App\Http\Requests\Pegawai;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAntreanLangsungRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPegawai() ?? false;
    }

    public function rules(): array
    {
        return [
            'jadwal_layanan_id' => ['required', Rule::exists('jadwal_layanan', 'id')->where('is_active', true)],
            'nik_peserta' => ['nullable', 'digits:16', Rule::exists('peserta', 'nik')],
            'nama_pengunjung' => ['required_without:nik_peserta', 'nullable', 'string', 'max:150'],
            'no_hp_pengunjung' => ['required_without:nik_peserta', 'nullable', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_without' => ':attribute wajib diisi jika NIK peserta terdaftar tidak diisi.',
            'jadwal_layanan_id.exists' => 'Jadwal layanan yang dipilih tidak aktif atau tidak tersedia.',
            'nik_peserta.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik_peserta.exists' => 'NIK tidak ditemukan pada data peserta terdaftar. Kosongkan NIK dan isi nama serta nomor HP pengunjung.',
            'no_hp_pengunjung.regex' => 'Nomor HP pengunjung tidak valid.',
            'catatan.max' => 'Catatan maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'jadwal_layanan_id' => 'Jadwal layanan',
            'nik_peserta' => 'NIK peserta',
            'nama_pengunjung' => 'Nama pengunjung',
            'no_hp_pengunjung' => 'Nomor HP pengunjung',
            'catatan' => 'Catatan',
        ];
    }
}
