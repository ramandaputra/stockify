<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'kasir_id',
        'shift',
        'tipe_pesanan',
        'metode_pembayaran',
        'total_bayar',
        'status',
        'alasan_batal',
        'dibatalkan_oleh',
        'dibatalkan_pada',
    ];

    protected $casts = [
        'dibatalkan_pada' => 'datetime',
    ];

    // Hanya transaksi yang tidak dibatalkan
    public function scopeAktif($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'dibatalkan');
        });
    }

    public function isDibatalkan(): bool
    {
        return $this->status === 'dibatalkan';
    }

    // Relasi ke User (Kasir)
    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    // Relasi ke User yang membatalkan
    public function dibatalkanOleh()
    {
        return $this->belongsTo(User::class, 'dibatalkan_oleh');
    }

    // Relasi ke DetailTransaksi
    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }
}
