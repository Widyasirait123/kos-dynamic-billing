<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTagihan extends Model
{
    use HasFactory;

    protected $table = 'detail_tagihan';

    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_tagihan',
        'id_komponen',
        'nominal',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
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

    public function komponenBiaya()
    {
        return $this->belongsTo(
            KomponenBiaya::class,
            'id_komponen',
            'id_komponen'
        );
    }
}