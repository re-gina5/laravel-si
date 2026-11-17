<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMahasiswaDokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        $mahasiswa = $this->route('mahasiswa');

        return $this->user()?->can('update', $mahasiswa) ?? false;
    }

    public function rules(): array
    {
        return [
            'kategori' => [
                'required',
                Rule::in(['ktm', 'surat', 'lainnya']),
            ],
            'dokumen' => [
                'required',
                'file',
                'mimes:pdf',
                'extensions:pdf',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori.required' => 'Pilih kategori dokumen.',
            'kategori.in' => 'Kategori harus KTM, surat, atau lainnya.',
            'dokumen.required' => 'Pilih dokumen PDF.',
            'dokumen.file' => 'Unggahan harus berupa file.',
            'dokumen.mimes' => 'Hanya dokumen PDF valid yang diterima.',
            'dokumen.extensions' => 'Ekstensi dokumen harus .pdf.',
            'dokumen.max' => 'Ukuran dokumen maksimal 5 MB.',
        ];
    }
}