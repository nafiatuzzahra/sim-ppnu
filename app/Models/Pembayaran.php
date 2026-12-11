<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $fillable = [
        'santri_id',
        'jenis_iuran_id',
        'periode_mulai',
        'periode_selesai',
        'jumlah',
        'status',
        'alasan_tolak',
        'diverifikasi_oleh',
        'diverifikasi_pada',
        'catatan',
        'tipe_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
            'jumlah' => 'decimal:2',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    public function jenisIuran(): BelongsTo
    {
        return $this->belongsTo(JenisIuran::class, 'jenis_iuran_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function getJumlahFormatAttribute(): string
    {
        if ($this->jenisIuran && $this->jenisIuran->satuan === 'kg') {
            return (float) $this->jumlah . ' kg';
        }

        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    /**
     * Hitung jumlah untuk iuran masak harian: hari * nominal
     */
    public static function hitungJumlahMasak(string|Carbon $mulai, string|Carbon $selesai, float $nominalPerHari): float
    {
        $startDate = Carbon::parse($mulai)->startOfDay();
        $endDate = Carbon::parse($selesai)->startOfDay();

        if ($endDate->lt($startDate)) {
            return 0;
        }

        $jumlahHari = $startDate->diffInDays($endDate) + 1; // inclusive
        return $jumlahHari * $nominalPerHari;
    }
}

