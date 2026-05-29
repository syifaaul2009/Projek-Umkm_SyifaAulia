<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
 protected $table = 'tb_users'; // Sesuaikan dengan nama migrasi Anda

// app/Models/User.php

protected $fillable = [
    'nama',
    'username',
    'email',
    'hp',
    'alamat',
    'password',
    'role',
];

// Relasi Riwayat Transaksi (Poin 4: Halaman Customer)
public function transaksi()
{
    return $this->hasMany(Transaksi::class, 'id_pelanggan', 'id');
}

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
