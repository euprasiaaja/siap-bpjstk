<?php

namespace App\Http\Requests\Admin;

use App\Models\Pegawai;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdatePegawaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $pegawai = Pegawai::findOrFail((int) $this->route('id'));

        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($pegawai->user_id)],
            'nip' => ['required', 'string', 'max:30', Rule::unique('pegawai', 'nip')->ignore($pegawai->id)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'loket_id' => ['nullable', Rule::exists('loket', 'id')],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah digunakan akun lain.',
            'max' => ':attribute maksimal :max karakter.',
            'confirmed' => 'Konfirmasi password tidak cocok.',
            'no_hp.regex' => 'Nomor HP tidak valid.',
            'loket_id.exists' => 'Loket yang dipilih tidak ditemukan.',
            'password.min' => 'Password minimal :min karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.numbers' => 'Password harus mengandung angka.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama lengkap',
            'email' => 'Email',
            'nip' => 'NIP',
            'jabatan' => 'Jabatan',
            'no_hp' => 'Nomor HP',
            'loket_id' => 'Loket',
            'password' => 'Password',
        ];
    }
}
