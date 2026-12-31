<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d'],
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            if ($validator->errors()->isEmpty() && $this->dari()->gt($this->sampai())) {
                $validator->errors()->add('dari', 'Tanggal awal harus sebelum tanggal akhir.');
            }

            if ($validator->errors()->isEmpty() && $this->dari()->diffInYears($this->sampai()) > 5) {
                $validator->errors()->add('dari', 'Rentang laporan maksimal 5 tahun.');
            }
        }];
    }

    public function messages(): array
    {
        return ['date_format' => 'Format tanggal belum benar.'];
    }

    public function dari(): Carbon
    {
        return $this->date('dari') ?? now()->subMonths(5)->startOfMonth();
    }

    public function sampai(): Carbon
    {
        return $this->date('sampai') ?? now();
    }

    protected function getRedirectUrl(): string
    {
        return route('laporan.index');
    }
}
