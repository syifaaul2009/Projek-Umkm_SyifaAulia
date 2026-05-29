<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Tambahkan ini
use Carbon\Carbon;

class Produk extends Model
{
    use SoftDeletes; // Mengaktifkan soft delete agar tidak terjadi Integrity Constraint Violation

    protected $table = 'tb_produk';

    protected $fillable = [
        'nama', 'harga', 'diskon', 'flashsale_mulai', 
        'flashsale_selesai', 'is_flashsale', 'stok', 
        'poto', 'kategori_id', 'deskripsi',
    ];

    protected $casts = [
        'flashsale_mulai' => 'datetime',
        'flashsale_selesai' => 'datetime',
        'harga' => 'integer',
        'diskon' => 'integer',
        'stok' => 'integer',
        'is_flashsale' => 'boolean',
    ];

    protected static function booted()
    {
        static::saving(function ($produk) {
            // Logika otomatisasi status flash sale
            if ($produk->diskon > 0 && $produk->is_flashsale) {
                if (!$produk->flashsale_mulai) {
                    $produk->flashsale_mulai = Carbon::now();
                }
            } else {
                $produk->is_flashsale = false;
                $produk->flashsale_mulai = null;
                $produk->flashsale_selesai = null;
            }
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // --- ACCESSORS ---

    public function getFlashsaleAktifAttribute(): bool
    {
        if (!$this->is_flashsale) {
            return false;
        }

        $now = Carbon::now();

        // Validasi waktu
        if ($this->flashsale_mulai && $this->flashsale_selesai) {
            return $this->flashsale_mulai <= $now && $this->flashsale_selesai >= $now;
        }
        
        // Jika hanya ada waktu mulai (berlaku selamanya sampai diskon dihapus)
        return $this->flashsale_mulai <= $now;
    }

    public function getHargaDiskonAttribute(): int
    {
        if ($this->flashsale_aktif && $this->diskon > 0) {
            return (int) ($this->harga - ($this->harga * ($this->diskon / 100)));
        }

        return (int) $this->harga;
    }

    public function getHargaFinalAttribute(): int
    {
        return $this->harga_diskon;
    }
}