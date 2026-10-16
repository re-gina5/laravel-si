<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateMahasiswaRequest extends StoreMahasiswaRequest
{
    public function rules(): array
    {
        $mahasiswa = $this->route('mahasiswa');

        $rules = parent::rules();

        $rules['nim'] = [
            'required',
            'string',
            'max:50',
            Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa),
        ];

        $rules['email'] = [
            'required',
            'email',
            'max:255',
            Rule::unique('mahasiswas', 'email')->ignore($mahasiswa),
        ];

        return $rules;
    }
}