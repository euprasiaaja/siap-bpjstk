<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'nik' => ['required', 'digits:16', 'unique:peserta,nik'],
            'no_kpj' => ['nullable', 'regex:/^[0-9]{8,20}$/'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'digits' => ':attribute harus terdiri dari :digits digit angka.',
            'max' => ':attribute maksimal :max karakter.',
            'confirmed' => 'Konfirmasi password tidak cocok.',
            'before' => 'Tanggal lahir tidak valid.',
            'in' => ':attribute tidak valid.',
            'no_hp.regex' => 'Nomor HP tidak valid (contoh: 081234567890).',
            'no_kpj.regex' => 'Nomor KPJ harus berupa angka 8-20 digit.',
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
            'nik' => 'NIK',
            'no_kpj' => 'Nomor KPJ',
            'no_hp' => 'Nomor HP',
            'tanggal_lahir' => 'Tanggal lahir',
            'jenis_kelamin' => 'Jenis kelamin',
            'alamat' => 'Alamat',
            'password' => 'Password',
        ];
    }
}