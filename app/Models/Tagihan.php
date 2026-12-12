<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihan';

    protected $primaryKey = 'id_tagihan';

    protected $fillable = [
        'id_penghuni',
        'periode',
        'tanggal_tagihan',
        'tanggal_jatuh_tempo',
        'total_tagihan',
        'status_tagihan',
    ];

    protected function casts(): array
    {
        return [
            'periode' => 'date',
            'tanggal_tagihan' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'total_tagihan' => 'decimal:2',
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

    public function detailTagihan()
    {
        return $this->hasMany(
            DetailTagihan::class,
            'id_tagihan',
            'id_tagihan'
        );
    }

    public function pembayaran()
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_tagihan',
            'id_tagihan'
        );
    }
}