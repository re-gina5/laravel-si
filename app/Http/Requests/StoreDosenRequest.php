<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDosenRequest extends FormRequest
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
                'exists:program_studis,id',
            ],
            'nidn' => [
                'required',
                'string',
                'max:20',
                'unique:dosens,nidn',
            ],
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'email' => [
                'required',
                'email',
                'max:150',
                'unique:dosens,email',
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],
            'mata_kuliah_ids' => [
                'nullable',
                'array',
            ],
            'mata_kuliah_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:mata_kuliahs,id',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'program_studi_id' => 'program studi',
            'nidn' => 'NIDN',
            'nama' => 'nama dosen',
            'email' => 'email',
            'no_hp' => 'nomor HP',
            'mata_kuliah_ids' => 'mata kuliah',
            'mata_kuliah_ids.*' => 'mata kuliah',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'exists' => ':attribute yang dipilih tidak tersedia.',
            'email' => 'Format email tidak valid.',
            'max.string' => ':attribute maksimal :max karakter.',
            'distinct' => 'Pilihan :attribute tidak boleh sama.',
        ];
    }
}