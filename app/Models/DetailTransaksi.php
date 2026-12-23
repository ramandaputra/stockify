<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksis';

    protected $fillable = ['transaksi_id', 'menu_id', 'qty'];

    // Relasi ke Transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    // Relasi ke Menu (tetap tampilkan nama menu lama pada riwayat transaksi)
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id')->withTrashed();
    }
}
