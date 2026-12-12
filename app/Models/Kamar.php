<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';

    protected $primaryKey = 'id_kamar';

    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'harga_sewa',
        'status_kamar',
    ];

    public function riwayatHunian()
    {
        return $this->hasMany(
            RiwayatHunian::class,
            'id_kamar',
            'id_kamar'
        );
    }

    public function getRouteKeyName()
    {
        return 'id_kamar';
    }
}