<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanPerubahan extends Model
{
    protected $table = 'pengajuan_perubahans';

    protected $fillable = [
        'pengaju_id',
        'penyetuju_id',
        'modul',
        'aksi',
        'target_id',
        'target_nama',
        'ringkasan',
        'payload',
        'status',
        'catatan_owner',
        'diproses_pada',
    ];

    protected $casts = [
        'payload' => 'array',
        'diproses_pada' => 'datetime',
    ];

    public function pengaju()
    {
        return $this->belongsTo(User::class, 'pengaju_id');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'penyetuju_id');
    }
}
