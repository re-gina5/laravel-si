<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateDosenRequest extends StoreDosenRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $dosen = $this->route('dosen');

        $rules['nidn'] = [
            'required',
            'string',
            'max:20',
            Rule::unique('dosens', 'nidn')->ignore($dosen->id),
        ];

        $rules['email'] = [
            'required',
            'email',
            'max:150',
            Rule::unique('dosens', 'email')->ignore($dosen->id),
        ];

        return $rules;
    }
}