<?php

namespace App\Http\Requests\Peserta;

use App\Models\Pengaturan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAntreanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPeserta() ?? false;
    }

    public function rules(): array
    {
        $jarakHari = max(1, (int) Pengaturan::ambil('jarak_pesan_antrean_hari', 14));
        $batasTanggal = today()->addDays($jarakHari)->toDateString();

        return [
            'jenis_layanan_id' => ['required', Rule::exists('jenis_layanan', 'id')->where('is_active', true)],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.$batasTanggal],
            'jadwal_layanan_id' => ['required', Rule::exists('jadwal_layanan', 'id')->where('is_active', true)],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        $jarakHari = max(1, (int) Pengaturan::ambil('jarak_pesan_antrean_hari', 14));

        return [
            'required' => ':attribute wajib dipilih.',
            'jenis_layanan_id.exists' => 'Jenis layanan yang dipilih tidak tersedia.',
            'jadwal_layanan_id.exists' => 'Jadwal pelayanan yang dipilih tidak tersedia.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan minimal hari ini.',
            'tanggal_kunjungan.before_or_equal' => "Tanggal kunjungan maksimal {$jarakHari} hari ke depan.",
            'catatan.max' => 'Catatan maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'jenis_layanan_id' => 'Jenis layanan',
            'tanggal_kunjungan' => 'Tanggal kunjungan',
            'jadwal_layanan_id' => 'Jam pelayanan',
            'catatan' => 'Catatan',
        ];
    }
}
