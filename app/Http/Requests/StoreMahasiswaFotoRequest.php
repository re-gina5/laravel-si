<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMahasiswaFotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $mahasiswa = $this->route('mahasiswa');

        return $this->user()?->can('update', $mahasiswa) ?? false;
    }

    public function rules(): array
    {
        return [
            'foto' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.required' => 'Silakan pilih foto terlebih dahulu.',
            'foto.file' => 'Unggahan harus berupa file.',
            'foto.image' => 'Berkas harus berupa gambar yang valid.',
            'foto.mimes' => 'Gunakan foto JPG, JPEG, PNG, atau WebP.',
            'foto.extensions' => 'Ekstensi foto tidak diizinkan.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}