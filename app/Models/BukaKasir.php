<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukaKasir extends Model
{
    protected $table = 'buka_kasirs';

    protected $fillable = [
        'user_id',
        'tanggal',
        'shift',
        'kas_awal',
        'catatan',
        'waktu_buka',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_buka' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
