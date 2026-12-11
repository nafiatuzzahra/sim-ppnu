<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PembayaranTunaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && ($user->isAdmin() || $user->isBendahara());
    }

    public function rules(): array
    {
        return [
            'santri_id' => ['required', 'exists:santris,id'],
            'jenis_iuran_id' => ['required', 'exists:jenis_iurans,id'],
            'periode_mulai' => ['required', 'date'],
            'periode_selesai' => ['required', 'date', 'after_or_equal:periode_mulai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'santri_id.required' => 'Pilih santri yang melakukan pembayaran.',
            'jenis_iuran_id.required' => 'Pilih jenis iuran.',
            'periode_mulai.required' => 'Tanggal awal periode wajib diisi.',
            'periode_selesai.required' => 'Tanggal akhir periode wajib diisi.',
        ];
    }
}

