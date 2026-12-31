<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class BukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'max:150'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'penulis' => ['bail', 'required', 'string', 'max:500', function ($attribute, $value, $fail) {
                $daftarNama = $this->daftarPenulis();

                if ($daftarNama === []) {
                    $fail('Tulis minimal satu nama penulis.');
                }

                if (collect($daftarNama)->contains(fn ($nama) => mb_strlen($nama) > 100)) {
                    $fail('Satu nama penulis maksimal 100 karakter.');
                }
            }],
            'tahun_terbit' => ['required', 'integer', 'between:1901,'.date('Y')],
            'harga' => ['required', 'integer', 'between:0,10000000'],
            'stok' => ['required', 'integer', 'between:0,100000'],
            'sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['required', 'max:5000'],
        ];
    }

    public function daftarPenulis(): array
    {
        return Str::of($this->input('penulis'))
            ->explode(',')
            ->map(fn ($nama) => trim($nama))
            ->filter()
            ->values()
            ->all();
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'between' => ':Attribute harus antara :min dan :max.',
            'exists' => ':Attribute tidak ada di daftar.',
            'sampul.image' => 'Sampul harus berupa gambar.',
            'sampul.mimes' => 'Sampul harus berformat JPG, PNG, atau WEBP.',
            'sampul.max' => 'Ukuran sampul maksimal 2 MB.',
            'sampul.uploaded' => 'Sampul gagal diunggah. Coba gambar yang lebih kecil.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori_id' => 'kategori',
            'tahun_terbit' => 'tahun terbit',
        ];
    }
}
