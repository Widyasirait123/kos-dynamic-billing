<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::orderBy('nomor_kamar', 'asc')->get();

        return view('kamar.index', compact('kamar'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => ['required', 'string', 'max:50', 'unique:kamar,nomor_kamar'],
            'tipe_kamar' => ['nullable', 'string', 'max:100'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'status_kamar' => ['required', 'in:Tersedia,Terisi'],
        ]);

        Kamar::create($validated);

        return redirect()
            ->route('kamar.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'nomor_kamar' => [
                'required',
                'string',
                'max:50',
                'unique:kamar,nomor_kamar,' . $kamar->id_kamar . ',id_kamar',
            ],
            'tipe_kamar' => ['nullable', 'string', 'max:100'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'status_kamar' => ['required', 'in:Tersedia,Terisi'],
        ]);

        $kamar->update($validated);

        return redirect()
            ->route('kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->riwayatHunian()->exists()) {
            return redirect()
                ->route('kamar.index')
                ->with(
                    'error',
                    'Kamar tidak dapat dihapus karena sudah memiliki riwayat hunian.'
                );
        }

        $kamar->delete();

        return redirect()
            ->route('kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}
