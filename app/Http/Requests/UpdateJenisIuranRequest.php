<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJenisIuranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', Rule::in(['rupiah', 'kg'])],
            'periode' => ['required', Rule::in(['harian', '2mingguan', 'bulanan'])],
            'penyetuju' => ['required', Rule::in(['bendahara', 'admin'])],
            'aktif' => ['nullable', 'boolean'],
        ];
    }
}

