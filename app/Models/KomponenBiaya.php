<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomponenBiaya extends Model
{
    use HasFactory;

    protected $table = 'komponen_biaya';

    protected $primaryKey = 'id_komponen';

    protected $fillable = [
        'nama_komponen',
        'jenis_biaya',
        'nominal_default',
        'status_komponen',
    ];

    protected function casts(): array
    {
        return [
            'nominal_default' => 'decimal:2',
        ];
    }

    public function detailTagihan()
    {
        return $this->hasMany(
            DetailTagihan::class,
            'id_komponen',
            'id_komponen'
        );
    }
}