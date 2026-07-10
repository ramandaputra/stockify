<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['nama_menu', 'harga_jual'];

    // Relasi ke Resep (Satu menu punya banyak bahan di resepnya)
    public function reseps()
    {
        return $this->hasMany(Resep::class, 'menu_id');
    }

    // Relasi ke DetailTransaksi
    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'menu_id');
    }
}