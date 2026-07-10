<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensis';

    protected $fillable = ['user_id', 'shift', 'waktu_masuk', 'waktu_keluar'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
