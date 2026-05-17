<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Barang;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori'
    ];

    // Relasi: satu kategori punya banyak barang
    public function barang()
    {
        return $this->hasMany(Barang::class);
    }
}
