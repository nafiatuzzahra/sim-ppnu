<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && ($user->isAdmin() || $user->isBendahara());
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'alasan_tolak' => ['required_if:status,ditolak', 'nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Keputusan verifikasi wajib ditentukan.',
            'alasan_tolak.required_if' => 'Alasan penolakan wajib diisi jika menolak pembayaran.',
        ];
    }
}

