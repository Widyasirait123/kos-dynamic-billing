<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatHunian extends Model
{
    use HasFactory;

    protected $table = 'riwayat_hunian';

    protected $primaryKey = 'id_hunian';

    protected $fillable = [
        'id_penghuni',
        'id_kamar',
        'tanggal_masuk',
        'tanggal_keluar',
        'status_hunian',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
        ];
    }

    public function penghuni()
    {
        return $this->belongsTo(
            Penghuni::class,
            'id_penghuni',
            'id_penghuni'
        );
    }

    public function kamar()
    {
        return $this->belongsTo(
            Kamar::class,
            'id_kamar',
            'id_kamar'
        );
    }
}