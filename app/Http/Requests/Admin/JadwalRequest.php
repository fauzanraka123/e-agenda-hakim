<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'id_hakim' => ['required', 'integer', 'exists:hakim,id_hakim'],
            'id_perkara' => ['required', 'integer', 'exists:perkara,id_perkara'],
            'tanggal_sidang' => ['required', 'date'],
            'jam_sidang' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_sidang'],
            'ruang_sidang' => ['required', 'string', 'max:100'],
            'status_sidang' => ['required', Rule::in(['terjadwal','berlangsung','selesai','ditunda'])],
        ];
    }

    public function messages(): array
    {
        return [
            'id_hakim.required' => 'Hakim wajib dipilih.',
            'id_hakim.integer'  => 'Hakim tidak valid.',
            'id_hakim.exists'   => 'Hakim tidak ditemukan.',

            'id_perkara.required' => 'Perkara wajib dipilih.',
            'id_perkara.integer'  => 'Perkara tidak valid.',
            'id_perkara.exists'   => 'Perkara tidak ditemukan.',

            'tanggal_sidang.required' => 'Tanggal sidang wajib diisi.',
            'tanggal_sidang.date'     => 'Format tanggal sidang tidak valid.',

            'jam_sidang.required'     => 'Jam sidang wajib diisi.',
            'jam_sidang.date_format'  => 'Format jam sidang harus HH:MM.',

            'jam_selesai.required'    => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai harus HH:MM.',
            'jam_selesai.after'       => 'Jam selesai harus lebih besar dari jam sidang.',

            'ruang_sidang.required' => 'Ruang sidang wajib diisi.',
            'ruang_sidang.string'   => 'Ruang sidang harus berupa teks.',
            'ruang_sidang.max'      => 'Ruang sidang maksimal :max karakter.',

            'status_sidang.required' => 'Status sidang wajib dipilih.',
            'status_sidang.in'       => 'Status sidang tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'id_hakim' => 'hakim',
            'id_perkara' => 'perkara',
            'tanggal_sidang' => 'tanggal sidang',
            'jam_sidang' => 'jam sidang',
            'jam_selesai' => 'jam selesai',
            'ruang_sidang' => 'ruang sidang',
            'status_sidang' => 'status sidang',
        ];
    }
}
