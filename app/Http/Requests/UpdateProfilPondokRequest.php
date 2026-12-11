<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilPondokRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hanya Admin yang bisa mengelola / memperbarui profil pondok
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul bagian profil pondok wajib diisi.',
            'isi.required' => 'Isi teks bagian profil pondok wajib diisi.',
        ];
    }
}
