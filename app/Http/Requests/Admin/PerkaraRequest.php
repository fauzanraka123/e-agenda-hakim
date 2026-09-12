<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerkaraRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengakses request ini.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    /**
     * Aturan validasi untuk data perkara.
     */
    public function rules(): array
    {
        // Ambil id_perkara dari route untuk keperluan unique ignore saat update
        $perkaraId = $this->route('id');

        return [
            'nomor_perkara' => [
                'required',
                'string',
                'max:100',
                Rule::unique('perkara', 'nomor_perkara')->ignore($perkaraId, 'id_perkara'),
            ],

            'jenis_perkara' => [
                'required',
                'string',
            ],

            'lama_perkara' => [
                'required',
                'integer',
                'min:1',
            ],

            'jumlah_pihak' => [
                'required',
                'integer',
                'min:2',
            ],

            'status_perkara' => [
                'required',
                Rule::in(['baru', 'diproses', 'terjadwal', 'selesai']),
            ],

            'tingkat_urgensi' => [
                'nullable',
                'string',
            ],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nomor_perkara.required' => 'Nomor perkara wajib diisi.',
            'nomor_perkara.string'   => 'Nomor perkara harus berupa teks.',
            'nomor_perkara.max'      => 'Nomor perkara maksimal :max karakter.',
            'nomor_perkara.unique'   => 'Nomor perkara sudah terdaftar.',

            'jenis_perkara.required' => 'Jenis perkara wajib diisi.',
            'jenis_perkara.string'   => 'Jenis perkara harus berupa teks.',

            'lama_perkara.required' => 'Lama perkara wajib diisi.',
            'lama_perkara.integer'  => 'Lama perkara harus berupa angka bulat.',
            'lama_perkara.min'      => 'Lama perkara minimal :min hari.',

            'jumlah_pihak.required' => 'Jumlah pihak wajib diisi.',
            'jumlah_pihak.integer'  => 'Jumlah pihak harus berupa angka bulat.',
            'jumlah_pihak.min'      => 'Jumlah pihak minimal :min pihak.',

            'status_perkara.required' => 'Status perkara wajib dipilih.',
            'status_perkara.in'       => 'Status perkara harus berupa baru, diproses, terjadwal, atau selesai.',
        ];
    }

    /**
     * Nama atribut yang lebih ramah.
     */
    public function attributes(): array
    {
        return [
            'nomor_perkara'   => 'nomor perkara',
            'jenis_perkara'   => 'jenis perkara',
            'lama_perkara'    => 'lama perkara',
            'jumlah_pihak'    => 'jumlah pihak',
            'status_perkara'  => 'status perkara',
            'tingkat_urgensi' => 'tingkat urgensi',
        ];
    }
}
