<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    // Menentukan nama tabel
    protected $table = 'tb_transaksi';

    // Menentukan primary key
    protected $primaryKey = 'id_transaksi';

    // Jika id_transaksi bukan integer auto-increment, tambahkan:
    // public $incrementing = true; 
    // protected $keyType = 'int';

    protected $fillable = [
        'id_pelanggan', 
        'tanggal', 
        'total_harga', 
        'metode_pembayaran', 
        'status',
        'alamat'
    ];

    /**
     * Relasi ke Detail Transaksi
     * Menggunakan hasMany karena satu transaksi bisa memiliki banyak item detail.
     */
    public function details(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    /**
     * Relasi ke User (Pelanggan)
     * Menggunakan belongsTo karena transaksi dimiliki oleh satu user/pelanggan.
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pelanggan', 'id');
    }

    /**
     * Seringkali di perlukan untuk memformat tanggal secara otomatis
     * Pastikan kolom 'tanggal' di database menggunakan tipe data datetime/timestamp
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}