<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Penghuni;
use App\Models\KomponenBiaya;
use App\Models\DetailTagihan;
use App\Models\RiwayatHunian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    public function index()
{
    $tagihan = Tagihan::with([
        'penghuni.user',
        'pembayaran',
    ])
        ->orderBy('periode', 'desc')
        ->orderBy('id_tagihan', 'desc')
        ->get();

    foreach ($tagihan as $item) {
        if (
            $item->status_tagihan === 'Belum Lunas' &&
            now()->startOfDay()->gt(
                \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)
            )
        ) {
            $item->update([
                'status_tagihan' => 'Terlambat',
            ]);
        }
    }

    return view('tagihan.index', compact('tagihan'));
}

    public function create()
    {
        $penghuni = Penghuni::with([
            'user',
            'riwayatHunian.kamar'
        ])
            ->where('status_tinggal', 'Aktif')
            ->orderBy('id_penghuni', 'asc')
            ->get();

        $komponenBiaya = KomponenBiaya::where(
            'status_komponen',
            'Aktif'
        )
            ->orderBy('nama_komponen', 'asc')
            ->get();

        return view(
            'tagihan.create',
            compact('penghuni', 'komponenBiaya')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_penghuni' =>
                'required|exists:penghuni,id_penghuni',

            'periode' =>
                'required|date_format:Y-m',

            'tanggal_tagihan' =>
                'required|date',

            'tanggal_jatuh_tempo' =>
                'required|date|after_or_equal:tanggal_tagihan',

            'komponen' =>
                'nullable|array',

            'komponen.*' =>
                'nullable|numeric|min:0',
        ]);

        $penghuni = Penghuni::where(
            'id_penghuni',
            $validated['id_penghuni']
        )
            ->where('status_tinggal', 'Aktif')
            ->firstOrFail();

        $hunianAktif = RiwayatHunian::with('kamar')
            ->where(
                'id_penghuni',
                $penghuni->id_penghuni
            )
            ->where('status_hunian', 'Aktif')
            ->firstOrFail();

        $periode = $validated['periode'] . '-01';

        $tagihanSudahAda = Tagihan::where(
            'id_penghuni',
            $penghuni->id_penghuni
        )
            ->where('periode', $periode)
            ->exists();

        if ($tagihanSudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'periode' =>
                        'Tagihan penghuni untuk periode tersebut sudah ada.',
                ]);
        }

        $komponenAktif = KomponenBiaya::where(
            'status_komponen',
            'Aktif'
        )->get();

        DB::transaction(function () use (
            $validated,
            $penghuni,
            $hunianAktif,
            $periode,
            $komponenAktif
        ) {
            $totalTagihan = 0;

            $tagihan = Tagihan::create([
                'id_penghuni' =>
                    $penghuni->id_penghuni,

                'periode' =>
                    $periode,

                'tanggal_tagihan' =>
                    $validated['tanggal_tagihan'],

                'tanggal_jatuh_tempo' =>
                    $validated['tanggal_jatuh_tempo'],

                'total_tagihan' =>
                    0,

                'status_tagihan' =>
                    'Belum Lunas',
            ]);

            foreach ($komponenAktif as $komponen) {
                $nominal = null;

                if (
                    $komponen->nama_komponen ===
                    'Sewa Kamar'
                ) {
                    $nominal =
                        $hunianAktif->kamar->harga_sewa;

                } elseif (
                    $komponen->jenis_biaya === 'Tetap'
                ) {
                    $nominal =
                        $komponen->nominal_default ?? 0;

                } else {
                    $nominal =
                        $validated['komponen']
                            [$komponen->id_komponen]
                        ?? null;
                }

                if (
                    $nominal === null ||
                    (float) $nominal <= 0
                ) {
                    continue;
                }

                DetailTagihan::create([
                    'id_tagihan' =>
                        $tagihan->id_tagihan,

                    'id_komponen' =>
                        $komponen->id_komponen,

                    'nominal' =>
                        $nominal,
                ]);

                $totalTagihan += (float) $nominal;
            }

            $tagihan->update([
                'total_tagihan' => $totalTagihan,
            ]);
        });

        return redirect()
            ->route('tagihan.index')
            ->with(
                'success',
                'Tagihan berhasil dibuat.'
            );
    }

    public function show(Tagihan $tagihan)
    {
        $tagihan->load([
            'penghuni.user',
            'penghuni.riwayatHunian.kamar',
            'detailTagihan.komponenBiaya',
        ]);

        return view(
            'tagihan.show',
            compact('tagihan')
        );
    }

    public function edit(Tagihan $tagihan)
    {
        
        if ($tagihan->status_tagihan === 'Lunas') {
            return redirect()
                ->route('tagihan.index')
                ->with(
                    'error',
                    'Tagihan yang sudah lunas tidak dapat diubah.'
                );
        }

        $pembayaranMenunggu = $tagihan->pembayaran()
            ->where('status_pembayaran', 'Menunggu Verifikasi')
            ->exists();

        if ($pembayaranMenunggu) {
            return redirect()
                ->route('tagihan.index')
                ->with(
                    'error',
                    'Tagihan tidak dapat diubah karena pembayaran sedang menunggu verifikasi.'
                );
        }

        $tagihan->load([
            'penghuni.user',
            'detailTagihan.komponenBiaya',
        ]);

        $komponenBiaya = KomponenBiaya::where(
            'status_komponen',
            'Aktif'
        )
            ->orderBy('nama_komponen', 'asc')
            ->get();

        return view(
            'tagihan.edit',
            compact('tagihan', 'komponenBiaya')
        );
    }

    public function update(
    Request $request,
    Tagihan $tagihan
    ) {

        if ($tagihan->status_tagihan === 'Lunas') {
            return redirect()
                ->route('tagihan.index')
                ->with(
                    'error',
                    'Tagihan yang sudah lunas tidak dapat diubah.'
                );
        }

        $pembayaranMenunggu = $tagihan->pembayaran()
            ->where(
                'status_pembayaran',
                'Menunggu Verifikasi'
            )
            ->exists();

        if ($pembayaranMenunggu) {
            return redirect()
                ->route('tagihan.index')
                ->with(
                    'error',
                    'Tagihan tidak dapat diubah karena pembayaran sedang menunggu verifikasi.'
                );
        }

        $validated = $request->validate([
            'tanggal_tagihan' =>
                'required|date',

            'tanggal_jatuh_tempo' =>
                'required|date|after_or_equal:tanggal_tagihan',

            'komponen' =>
                'nullable|array',

            'komponen.*' =>
                'nullable|numeric|min:0',
        ]);

        $hunianAktif = RiwayatHunian::with('kamar')
            ->where(
                'id_penghuni',
                $tagihan->id_penghuni
            )
            ->where('status_hunian', 'Aktif')
            ->first();

        if (!$hunianAktif) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Data kamar aktif penghuni tidak ditemukan.'
                );
        }

        $komponenAktif = KomponenBiaya::where(
            'status_komponen',
            'Aktif'
        )->get();

        DB::transaction(function () use (
            $validated,
            $tagihan,
            $hunianAktif,
            $komponenAktif
        ) {
            $totalTagihan = 0;

            // Hapus rincian lama agar dapat dihitung ulang
            DetailTagihan::where(
                'id_tagihan',
                $tagihan->id_tagihan
            )->delete();

            foreach ($komponenAktif as $komponen) {
                $nominal = null;

                if (
                    $komponen->nama_komponen ===
                    'Sewa Kamar'
                ) {
                    $nominal =
                        $hunianAktif->kamar->harga_sewa;

                } elseif (
                    $komponen->jenis_biaya === 'Tetap'
                ) {
                    $nominal =
                        $komponen->nominal_default ?? 0;

                } else {
                    $nominal =
                        $validated['komponen']
                            [$komponen->id_komponen]
                        ?? null;
                }

                if (
                    $nominal === null ||
                    (float) $nominal <= 0
                ) {
                    continue;
                }

                DetailTagihan::create([
                    'id_tagihan' =>
                        $tagihan->id_tagihan,

                    'id_komponen' =>
                        $komponen->id_komponen,

                    'nominal' =>
                        $nominal,
                ]);

                $totalTagihan += (float) $nominal;
            }

            $statusTagihan = 'Belum Lunas';

            if (
                now()->startOfDay()->gt(
                    \Carbon\Carbon::parse(
                        $validated['tanggal_jatuh_tempo']
                    )
                )
            ) {
                $statusTagihan = 'Terlambat';
            }

            $tagihan->update([
                'tanggal_tagihan' =>
                    $validated['tanggal_tagihan'],

                'tanggal_jatuh_tempo' =>
                    $validated['tanggal_jatuh_tempo'],

                'total_tagihan' =>
                    $totalTagihan,

                'status_tagihan' =>
                    $statusTagihan,
            ]);
        });

        return redirect()
            ->route(
                'tagihan.show',
                $tagihan->id_tagihan
            )
            ->with(
                'success',
                'Tagihan berhasil diperbarui.'
            );
    }

    public function destroy(Tagihan $tagihan)
    {
        //
    }
}