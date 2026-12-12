<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;

class TagihanPenghuniController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $penghuni = $user->penghuni;

        if (!$penghuni) {
            abort(403, 'Data penghuni tidak ditemukan.');
        }

        $this->updateStatusTerlambat($penghuni->id_penghuni);

        $tagihan = Tagihan::where(
            'id_penghuni',
            $penghuni->id_penghuni
        )
            ->orderBy('periode', 'desc')
            ->get();

        return view(
            'penghuni.tagihan.index',
            compact('tagihan')
        );
    }

    public function show(Tagihan $tagihan)
    {
        $user = Auth::user();

        $penghuni = $user->penghuni;

        if (!$penghuni) {
            abort(403, 'Data penghuni tidak ditemukan.');
        }

        if (
            $tagihan->id_penghuni !==
            $penghuni->id_penghuni
        ) {
            abort(
                403,
                'Anda tidak memiliki akses ke tagihan ini.'
            );
        }

        $this->updateStatusTerlambat(
            $penghuni->id_penghuni
        );

        $tagihan->refresh();

        $tagihan->load([
            'penghuni.user',
            'detailTagihan.komponenBiaya',
        ]);

        return view(
            'penghuni.tagihan.show',
            compact('tagihan')
        );
    }

    public function riwayat()
    {
        $user = Auth::user();

        $penghuni = $user->penghuni;

        if (!$penghuni) {
            abort(403, 'Data penghuni tidak ditemukan.');
        }

        $this->updateStatusTerlambat(
            $penghuni->id_penghuni
        );

        $tagihan = Tagihan::with([
            'pembayaran'
        ])
            ->where(
                'id_penghuni',
                $penghuni->id_penghuni
            )
            ->orderBy('periode', 'desc')
            ->get();

        return view(
            'penghuni.tagihan.riwayat',
            compact('tagihan')
        );
    }

    private function updateStatusTerlambat($idPenghuni)
    {
        Tagihan::where(
            'id_penghuni',
            $idPenghuni
        )
            ->where(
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
    }
}