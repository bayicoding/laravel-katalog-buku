<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori')->ignore($this->route('kategori')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Nama kategori wajib diisi.',
            'max' => 'Nama kategori maksimal :max karakter.',
            'unique' => 'Kategori ini sudah ada.',
        ];
    }
}
