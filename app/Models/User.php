<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'password',
        'role',
        'status_akun',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function penghuni()
    {
        return $this->hasOne(
            Penghuni::class,
            'id_user',
            'id_user'
        );
    }

    public function verifikasiPembayaran()
    {
        return $this->hasMany(
            VerifikasiPembayaran::class,
            'id_user',
            'id_user'
        );
    }
}