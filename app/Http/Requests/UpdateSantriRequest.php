<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSantriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $santriId = $this->route('santri')?->id ?? $this->route('santri');

        return [
            'nis' => ['required', 'string', 'max:30', Rule::unique('santris', 'nis')->ignore($santriId)],
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'nama_wali' => ['required', 'string', 'max:255'],
            'kamar' => ['required', 'string', 'max:50'],
            'kelas' => ['required', 'string', 'max:50'],
            'status' => ['required', Rule::in(['aktif', 'alumni'])],
            'user_id' => ['nullable', 'exists:users,id', Rule::unique('santris', 'user_id')->ignore($santriId)],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required' => 'Nomor Induk Santri (NIS) wajib diisi.',
            'nis.unique' => 'NIS sudah digunakan oleh santri lain.',
            'nama.required' => 'Nama santri wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'nama_wali.required' => 'Nama wali santri wajib diisi.',
            'kamar.required' => 'Kamar santri wajib diisi.',
            'kelas.required' => 'Kelas santri wajib diisi.',
        ];
    }
}

