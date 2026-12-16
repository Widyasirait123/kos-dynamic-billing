<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Pembayaran;
use App\Models\Tagihan;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        Tagihan::where('status_tagihan', 'Belum Lunas')
            ->whereDate('tanggal_jatuh_tempo', '<', now()->toDateString())
            ->update([
                'status_tagihan' => 'Terlambat'
            ]);

        $request->validate([
            'tunggakan_periode' => 'nullable|date_format:Y-m',
            'pembayaran_periode' => 'nullable|date_format:Y-m',
        ]);

        $periodeTunggakan = $request->input('tunggakan_periode');
        $periodePembayaran = $request->input('pembayaran_periode');

        // Data tunggakan
        $queryTunggakan = Tagihan::with('penghuni.user')
            ->whereIn('status_tagihan', [
                'Belum Lunas',
                'Terlambat'
            ]);

        if ($periodeTunggakan) {
            $tanggalTunggakan = Carbon::createFromFormat(
                'Y-m',
                $periodeTunggakan
            );

            $queryTunggakan
                ->whereYear('periode', $tanggalTunggakan->year)
                ->whereMonth('periode', $tanggalTunggakan->month);
        }

        $tunggakan = $queryTunggakan
            ->orderBy('periode', 'desc')
            ->get();

        $totalTunggakan = $tunggakan->sum('total_tagihan');

        // Riwayat pembayaran
        $queryPembayaran = Pembayaran::with(
            'tagihan.penghuni.user'
        );

        if ($periodePembayaran) {
            $tanggalPembayaran = Carbon::createFromFormat(
                'Y-m',
                $periodePembayaran
            );

            $queryPembayaran->whereHas(
                'tagihan',
                function ($query) use ($tanggalPembayaran) {
                    $query
                        ->whereYear('periode', $tanggalPembayaran->year)
                        ->whereMonth('periode', $tanggalPembayaran->month);
                }
            );
        }

        $pembayaran = $queryPembayaran
            ->orderBy('tanggal_pembayaran', 'desc')
            ->get();

        return view('laporan.index', compact(
            'tunggakan',
            'pembayaran',
            'totalTunggakan',
            'periodeTunggakan',
            'periodePembayaran'
        ));
    }
}
