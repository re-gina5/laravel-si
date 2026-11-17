<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMahasiswaRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'program_studi_id' => [
                'required',
                'integer',
                'exists:program_studis,id',
            ],
            'nim' => [
                'required',
                'string',
                'max:50',
                Rule::unique('mahasiswas', 'nim'),
            ],
            'nama' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('mahasiswas', 'email'),
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],
            'angkatan' => [
                'required',
                'integer',
                'between:2000,' . date('Y'),
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'cuti', 'lulus']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'max' => ':attribute maksimal :max karakter.',
            'unique' => ':attribute sudah digunakan.',
            'exists' => ':attribute yang dipilih tidak tersedia.',
            'email.email' => 'Format email tidak valid.',
            'angkatan.between' => 'Angkatan harus antara 2000 dan ' . date('Y') . '.',
            'status.in' => 'Status harus aktif, cuti, atau lulus.',
        ];
    }

    public function attributes(): array
    {
        return [
            'program_studi_id' => 'Program studi',
            'nim' => 'NIM',
            'nama' => 'Nama',
            'email' => 'Email',
            'no_hp' => 'Nomor HP',
            'angkatan' => 'Angkatan',
            'status' => 'Status',
        ];
    }
}