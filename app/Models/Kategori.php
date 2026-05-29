<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // Jika nama tabel kamu di database adalah 'kategori'
    protected $table = 'tb_kategori'; 

    protected $fillable = ['nama_kategori'];

    // Relasi ke produk (opsional tapi berguna)
   public function produk()
{
    return $this->hasMany(Produk::class, 'kategori_id', 'id');
}
}