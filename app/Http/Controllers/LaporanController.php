<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Pembayaran;

class LaporanController extends Controller
{
    public function index()
{
    Tagihan::where(
        'status_tagihan',
        'Belum Lunas'
    )
        ->whereDate(
            'tanggal_jatuh_tempo',
            '<',
            now()->toDateString()
        )
        ->update([
            'status_tagihan' => 'Terlambat',
        ]);

    $pembayaran = Pembayaran::with([
        'tagihan.penghuni.user'
    ])
        ->orderBy('tanggal_pembayaran', 'desc')
        ->get();

    $tunggakan = Tagihan::with([
        'penghuni.user'
    ])
        ->whereIn('status_tagihan', [
            'Belum Lunas',
            'Terlambat',
        ])
        ->orderBy('periode', 'desc')
        ->get();

    $totalTunggakan = $tunggakan->sum(
        'total_tagihan'
    );

    return view(
        'laporan.index',
        compact(
            'pembayaran',
            'tunggakan',
            'totalTunggakan'
        )
    );
}
}