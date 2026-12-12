<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_tagihan',
        'tanggal_pembayaran',
        'jumlah_bayar',
        'bukti_pembayaran',
        'status_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembayaran' => 'datetime',
            'jumlah_bayar' => 'decimal:2',
        ];
    }

    public function tagihan()
    {
        return $this->belongsTo(
            Tagihan::class,
            'id_tagihan',
            'id_tagihan'
        );
    }

    public function verifikasiPembayaran()
    {
        return $this->hasOne(
            VerifikasiPembayaran::class,
            'id_pembayaran',
            'id_pembayaran'
        );
    }
}