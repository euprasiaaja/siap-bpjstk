<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveLoketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'nama' => ['required', 'string', 'max:50', Rule::unique('loket', 'nama')->ignore($id)],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'jenis_layanan' => ['nullable', 'array'],
            'jenis_layanan.*' => ['integer', Rule::exists('jenis_layanan', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => 'Nama loket sudah ada.',
            'max' => ':attribute maksimal :max karakter.',
            'jenis_layanan.*.exists' => 'Jenis layanan tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'Nama loket',
            'keterangan' => 'Keterangan',
            'jenis_layanan' => 'Jenis layanan',
        ];
    }
}
