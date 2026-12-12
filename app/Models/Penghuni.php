<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    use HasFactory;

    protected $table = 'penghuni';

    protected $primaryKey = 'id_penghuni';

    protected $fillable = [
        'id_user',
        'alamat',
        'status_tinggal',
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    public function riwayatHunian()
    {
        return $this->hasMany(
            RiwayatHunian::class,
            'id_penghuni',
            'id_penghuni'
        );
    }

    public function tagihan()
    {
        return $this->hasMany(
            Tagihan::class,
            'id_penghuni',
            'id_penghuni'
        );
    }
}