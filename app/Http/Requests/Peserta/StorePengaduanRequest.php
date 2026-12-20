<?php

namespace App\Http\Requests\Peserta;

use App\Models\Pengaturan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengaduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPeserta() ?? false;
    }

    public function rules(): array
    {
        $maks = (int) Pengaturan::ambil('maks_lampiran', 3);
        $kb = (int) Pengaturan::ambil('maks_ukuran_lampiran_kb', 2048);

        return [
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
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'judul.min' => 'Judul minimal :min karakter.',
            'judul.max' => 'Judul maksimal :max karakter.',
            'deskripsi.min' => 'Deskripsi minimal :min karakter agar masalah dapat dipahami.',
            'deskripsi.max' => 'Deskripsi maksimal :max karakter.',
            'lampiran.max' => "Maksimal {$maks} lampiran.",
            'lampiran.*.mimes' => 'Lampiran harus berformat JPG, PNG, atau PDF.',
            'lampiran.*.mimetypes' => 'Lampiran harus berformat JPG, PNG, atau PDF.',
            'lampiran.*.max' => "Ukuran tiap lampiran maksimal {$mb} MB.",
            'lampiran.*.uploaded' => "Lampiran gagal diunggah. Pastikan ukurannya tidak lebih dari {$mb} MB.",
            'lampiran.*.file' => 'Lampiran tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return ['kategori_id' => 'Kategori', 'judul' => 'Judul', 'deskripsi' => 'Deskripsi'];
    }
}