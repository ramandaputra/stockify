<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutupKasir extends Model
{
    protected $table = 'tutup_kasirs';

    protected $fillable = [
        'user_id',
        'tanggal',
        'shift',
        'jumlah_transaksi',
        'kas_awal',
        'total_tunai',
        'total_non_tunai',
        'total_sistem',
        'uang_fisik',
        'selisih',
        'catatan',
        'waktu_tutup',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_tutup' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
