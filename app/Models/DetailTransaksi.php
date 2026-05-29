<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'tb_detail';

    protected $fillable = [
        'id_transaksi', 
        'id_produk', 
        'jumlah', 
        'harga',
        'subtotal' // WAJIB TAMBAHKAN INI
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id');
    }
}