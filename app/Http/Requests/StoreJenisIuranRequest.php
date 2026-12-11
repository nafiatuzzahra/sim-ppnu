<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJenisIuranRequest extends FormRequest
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

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama jenis iuran wajib diisi.',
            'nominal.required' => 'Nominal atau takaran iuran wajib diisi.',
            'satuan.required' => 'Satuan iuran wajib dipilih (rupiah / kg).',
            'periode.required' => 'Periode iuran wajib dipilih.',
            'penyetuju.required' => 'Pihak penyetuju wajib dipilih (bendahara / admin).',
        ];
    }
}

