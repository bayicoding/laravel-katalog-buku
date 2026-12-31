<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_penerima' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'regex:/^[0-9+\- ]{8,20}$/'],
            'alamat' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'telepon.regex' => 'Telepon berisi 8 sampai 20 angka.',
        ];
    }

    public function attributes(): array
    {
        return ['nama_penerima' => 'nama penerima'];
    }
}
