<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\VerifikasiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiPembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with([
            'tagihan.penghuni.user'
        ])
            ->orderBy('tanggal_pembayaran', 'desc')
            ->get();

        return view(
            'verifikasi-pembayaran.index',
            compact('pembayaran')
        );
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load([
            'tagihan.penghuni.user',
            'verifikasiPembayaran'
        ]);

        return view(
            'verifikasi-pembayaran.show',
            compact('pembayaran')
        );
    }

    public function terima(Pembayaran $pembayaran)
    {
        if ($pembayaran->status_pembayaran !== 'Menunggu Verifikasi') {
            return back()->withErrors([
                'verifikasi' =>
                    'Pembayaran ini sudah pernah diverifikasi.'
            ]);
        }

        DB::transaction(function () use ($pembayaran) {

            VerifikasiPembayaran::create([
                'id_pembayaran' => $pembayaran->id_pembayaran,
                'id_user' => Auth::id(),
                'tanggal_verifikasi' => now(),
                'status_verifikasi' => 'Diterima',
                'catatan' => null,
            ]);

            $pembayaran->update([
                'status_pembayaran' => 'Lunas',
            ]);

            $pembayaran->tagihan->update([
                'status_tagihan' => 'Lunas',
            ]);
        });

        return redirect()
            ->route('verifikasi-pembayaran.index')
            ->with(
                'success',
                'Pembayaran berhasil diterima.'
            );
    }

    public function tolak(
        Request $request,
        Pembayaran $pembayaran
    ) {
        if ($pembayaran->status_pembayaran !== 'Menunggu Verifikasi') {
            return back()->withErrors([
                'verifikasi' =>
                    'Pembayaran ini sudah pernah diverifikasi.'
            ]);
        }

        $validated = $request->validate([
            'catatan' => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        DB::transaction(function () use (
            $pembayaran,
            $validated
        ) {
            VerifikasiPembayaran::create([
                'id_pembayaran' => $pembayaran->id_pembayaran,
                'id_user' => Auth::id(),
                'tanggal_verifikasi' => now(),
                'status_verifikasi' => 'Ditolak',
                'catatan' => $validated['catatan'],
            ]);

            $pembayaran->update([
                'status_pembayaran' => 'Ditolak',
            ]);
        });

        return redirect()
            ->route('verifikasi-pembayaran.index')
            ->with(
                'success',
                'Pembayaran ditolak. Penghuni dapat mengunggah bukti pembayaran kembali.'
            );
    }
}