<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisIuran extends Model
{
    protected $table = 'jenis_iurans';

    protected $fillable = [
        'nama',
        'nominal',
        'satuan',
        'periode',
        'penyetuju',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'aktif' => 'boolean',
        ];
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'jenis_iuran_id');
    }

    public function getNominalFormatAttribute(): string
    {
        if ($this->satuan === 'kg') {
            return (int) $this->nominal . ' kg';
        }

        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }
}

