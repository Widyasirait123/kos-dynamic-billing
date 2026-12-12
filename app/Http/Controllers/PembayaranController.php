<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function store(Request $request, Tagihan $tagihan)
    {
        $user = Auth::user();

        $penghuni = $user->penghuni;

        if (!$penghuni) {
            abort(403, 'Data penghuni tidak ditemukan.');
        }

        if ($tagihan->id_penghuni !== $penghuni->id_penghuni) {
            abort(403, 'Anda tidak memiliki akses ke tagihan ini.');
        }

        if ($tagihan->status_tagihan === 'Lunas') {
            return back()->withErrors([
                'pembayaran' => 'Tagihan ini sudah lunas.',
            ]);
        }

        $pembayaranMenunggu = Pembayaran::where(
            'id_tagihan',
            $tagihan->id_tagihan
        )
            ->where('status_pembayaran', 'Menunggu Verifikasi')
            ->exists();

        if ($pembayaranMenunggu) {
            return back()->withErrors([
                'pembayaran' =>
                    'Bukti pembayaran sebelumnya masih menunggu verifikasi.',
            ]);
        }

        $validated = $request->validate([
            'bukti_pembayaran' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ]);

        $path = $validated['bukti_pembayaran']->store(
            'bukti-pembayaran',
            'public'
        );

        Pembayaran::create([
            'id_tagihan' => $tagihan->id_tagihan,
            'tanggal_pembayaran' => now(),
            'jumlah_bayar' => $tagihan->total_tagihan,
            'bukti_pembayaran' => $path,
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);

        return redirect()
            ->route('penghuni.tagihan.show', $tagihan->id_tagihan)
            ->with(
                'success',
                'Bukti pembayaran berhasil diunggah dan menunggu verifikasi.'
            );
    }
}