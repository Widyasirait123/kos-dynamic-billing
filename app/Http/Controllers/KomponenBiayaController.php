<?php

namespace App\Http\Controllers;

use App\Models\KomponenBiaya;
use Illuminate\Http\Request;

class KomponenBiayaController extends Controller
{
    public function index()
    {
        $komponenBiaya = KomponenBiaya::orderBy('nama_komponen', 'asc')
            ->get();

        return view(
            'komponen-biaya.index',
            compact('komponenBiaya')
        );
    }

    public function create()
    {
        return view('komponen-biaya.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'nama_komponen' => 'required|string|max:255',
        'jenis_biaya' => 'required|in:Tetap,Berubah,Kondisional',
        'nominal_default' => 'nullable|numeric|min:0',
        'status_komponen' => 'required|in:Aktif,Tidak Aktif',
        ]);

        KomponenBiaya::create($validated);

        return redirect()
            ->route('komponen-biaya.index')
            ->with('success', 'Komponen biaya berhasil ditambahkan.');
    }

    public function show(KomponenBiaya $komponenBiaya)
    {
        //
    }

    public function edit(KomponenBiaya $komponenBiaya)
    {
        return view(
        'komponen-biaya.edit',
        compact('komponenBiaya')
        );
    }

    public function update(
       Request $request,
       KomponenBiaya $komponenBiaya
    ) {
        $validated = $request->validate([
            'nama_komponen' => 'required|string|max:255',
            'jenis_biaya' => 'required|in:Tetap,Berubah,Kondisional',
            'nominal_default' => 'nullable|numeric|min:0',
            'status_komponen' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $komponenBiaya->update($validated);

        return redirect()
            ->route('komponen-biaya.index')
            ->with(
                'success',
                'Komponen biaya berhasil diperbarui.'
            );
    }

    public function destroy(KomponenBiaya $komponenBiaya)
    {
        $sudahDigunakan = $komponenBiaya
            ->detailTagihan()
            ->exists();

        if ($sudahDigunakan) {
            return redirect('/komponen-biaya')
                ->with(
                    'error',
                    'Komponen biaya tidak dapat dihapus karena sudah digunakan pada tagihan. Silakan ubah status menjadi Tidak Aktif.'
                );
        }

        $komponenBiaya->delete();

        return redirect('/komponen-biaya')
            ->with(
                'success',
                'Komponen biaya berhasil dihapus.'
            );
    }
}