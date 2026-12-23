<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;
    protected $fillable = ['nama_menu', 'kategori', 'ukuran', 'harga_jual', 'gambar', 'cara_membuat', 'is_recommended'];

    protected $casts = [
        'is_recommended' => 'boolean',
    ];

    public function reseps()
    {
        return $this->hasMany(Resep::class, 'menu_id');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'menu_id');
    }
}
