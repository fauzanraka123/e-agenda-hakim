<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HakimRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengakses request ini.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    /**
     * Aturan validasi untuk data hakim.
     * Mendukung create (POST) dan update (PUT/PATCH) secara otomatis.
     */
    public function rules(): array
    {
        // Ambil id_hakim dari route untuk keperluan unique ignore saat update
        $hakimId = $this->route('id');

        // Ambil id_user dari record hakim yang sedang diedit (jika ada)
        $userId = null;
        if ($hakimId) {
            $hakim  = \App\Models\Hakim::find($hakimId);
            $userId = $hakim?->id_user;
        }

        if (! $hakimId) {
            return [
                'user_id' => [
                    'required',
                    'integer',
                    Rule::exists('users', 'id')->where(fn ($query) => $query->where('is_active', true)),
                    Rule::unique('hakim', 'id_user'),
                ],
                'nip' => [
                    'required',
                    'string',
                    'digits:18',
                    Rule::unique('hakim', 'nip'),
                ],
                'status' => [
                    'required',
                    Rule::in(['aktif', 'nonaktif']),
                ],
            ];
        }

        return [
            'nama_hakim' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],

            'nip' => [
                'required',
                'string',
                'digits:18',
                Rule::unique('hakim', 'nip')->ignore($hakimId, 'id_hakim'),
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],

            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nama_hakim.required' => 'Nama hakim wajib diisi.',
            'nama_hakim.string'   => 'Nama hakim harus berupa teks.',
            'nama_hakim.min'      => 'Nama hakim minimal :min karakter.',
            'nama_hakim.max'      => 'Nama hakim maksimal :max karakter.',

            'nip.required' => 'NIP wajib diisi.',
            'nip.digits'   => 'NIP harus terdiri dari 18 digit angka.',
            'nip.unique'   => 'NIP sudah terdaftar, gunakan NIP lain.',

            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.max'      => 'Email maksimal :max karakter.',
            'email.unique'   => 'Email sudah terdaftar, gunakan email lain.',

            'status.required' => 'Status hakim wajib dipilih.',
            'status.in'       => 'Status harus berupa aktif atau nonaktif.',
            'user_id.required' => 'Akun hasil register wajib dipilih.',
            'user_id.exists' => 'Akun yang dipilih tidak tersedia untuk disetujui.',
            'user_id.unique' => 'Akun tersebut sudah terdaftar sebagai hakim.',
        ];
    }

    /**
     * Nama atribut yang lebih ramah untuk pesan error.
     */
    public function attributes(): array
    {
        return [
            'nama_hakim' => 'nama hakim',
            'nip'        => 'NIP',
            'email'      => 'email',
            'status'     => 'status',
            'user_id'    => 'akun register',
        ];
    }
}
