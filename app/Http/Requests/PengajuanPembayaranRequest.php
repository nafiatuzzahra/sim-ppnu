<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengajuanPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSantri() ?? false;
    }

    public function rules(): array
    {
        return [
            'jenis_iuran_id' => ['required', 'exists:jenis_iurans,id'],
            'periode_mulai' => ['required', 'date'],
            'periode_selesai' => ['required', 'date', 'after_or_equal:periode_mulai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_iuran_id.required' => 'Silakan pilih jenis iuran yang akan diajukan.',
            'periode_mulai.required' => 'Tanggal awal periode pembayaran wajib diisi.',
            'periode_selesai.required' => 'Tanggal akhir periode pembayaran wajib diisi.',
            'periode_selesai.after_or_equal' => 'Tanggal akhir periode tidak boleh lebih awal dari tanggal awal.',
        ];
    }
}

