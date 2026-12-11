<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJadwalPiketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'santri_id' => ['required', 'exists:santris,id'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'santri_id.required' => 'Santri yang bertugas wajib dipilih.',
            'tanggal.required' => 'Tanggal piket wajib diisi.',
            'keterangan.required' => 'Keterangan tugas piket wajib diisi.',
        ];
    }
}

