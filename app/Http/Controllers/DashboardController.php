<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Tagihan;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $kamarTerisi = Kamar::where('status_kamar', 'Terisi')->count();

        $kamarTersedia = Kamar::where('status_kamar', 'Tersedia')->count();

        $tagihanBelumLunas = Tagihan::where('status_tagihan', '!=', 'Lunas')->count();

        $totalTunggakan = Tagihan::where('status_tagihan', '!=', 'Lunas')->sum('total_tagihan');

        $pembayaranTerbaru = Pembayaran::with('tagihan.penghuni.user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'kamarTerisi',
            'kamarTersedia',
            'tagihanBelumLunas',
            'totalTunggakan',
            'pembayaranTerbaru'
        ));
    }
}