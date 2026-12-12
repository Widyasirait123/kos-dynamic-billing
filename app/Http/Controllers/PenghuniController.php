<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\RiwayatHunian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghuni = Penghuni::with(['user', 'riwayatHunian.kamar'])
            ->orderBy('id_penghuni', 'desc')
            ->get();

        return view('penghuni.index', compact('penghuni'));
    }

    public function create()
    {
        $kamar = Kamar::where('status_kamar', 'Tersedia')
            ->orderBy('nomor_kamar', 'asc')
            ->get();

        return view('penghuni.create', compact('kamar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'tanggal_masuk' => 'required|date',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $kamar = Kamar::where('id_kamar', $validated['id_kamar'])
            ->where('status_kamar', 'Tersedia')
            ->first();

        if (!$kamar) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_kamar' => 'Kamar yang dipilih sudah tidak tersedia.',
                ]);
        }

        DB::transaction(function () use ($validated, $kamar) {
            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
                'password' => $validated['password'],
                'role' => 'Penghuni',
                'status_akun' => 'Aktif',
            ]);

            $penghuni = Penghuni::create([
                'id_user' => $user->id_user,
                'alamat' => $validated['alamat'] ?? null,
                'status_tinggal' => 'Aktif',
            ]);

            RiwayatHunian::create([
                'id_penghuni' => $penghuni->id_penghuni,
                'id_kamar' => $kamar->id_kamar,
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'tanggal_keluar' => null,
                'status_hunian' => 'Aktif',
            ]);

            $kamar->update([
                'status_kamar' => 'Terisi',
            ]);
        });

        return redirect()
            ->route('penghuni.index')
            ->with(
                'success',
                'Data penghuni dan akun penghuni berhasil ditambahkan.'
            );
    }

    public function show(Penghuni $penghuni)
    {
        //
    }

    public function edit(Penghuni $penghuni)
    {
        $penghuni->load(['user', 'riwayatHunian.kamar']);

        $hunianAktif = $penghuni->riwayatHunian
            ->where('status_hunian', 'Aktif')
            ->first();

        $kamar = Kamar::where('status_kamar', 'Tersedia')
            ->when($hunianAktif, function ($query) use ($hunianAktif) {
                $query->orWhere(
                    'id_kamar',
                    $hunianAktif->id_kamar
                );
            })
            ->orderBy('nomor_kamar', 'asc')
            ->get();

        return view(
            'penghuni.edit',
            compact('penghuni', 'hunianAktif', 'kamar')
        );
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'
                . $penghuni->id_user . ',id_user',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'id_kamar' => 'nullable|required_if:status_tinggal,Aktif'
                . '|exists:kamar,id_kamar',
            'status_tinggal' => 'required|in:Aktif,Tidak Aktif',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $penghuni->load(['user', 'riwayatHunian']);

        $hunianAktif = $penghuni->riwayatHunian
            ->where('status_hunian', 'Aktif')
            ->first();

        DB::transaction(function () use (
            $validated,
            $penghuni,
            $hunianAktif
        ) {
            $dataUser = [
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
            ];

            if (!empty($validated['password'])) {
                $dataUser['password'] = $validated['password'];
            }

            // Jika penghuni dinonaktifkan
            if ($validated['status_tinggal'] === 'Tidak Aktif') {
                $dataUser['status_akun'] = 'Tidak Aktif';

                $penghuni->user->update($dataUser);

                $penghuni->update([
                    'alamat' => $validated['alamat'] ?? null,
                    'status_tinggal' => 'Tidak Aktif',
                ]);

                if ($hunianAktif) {
                    $hunianAktif->update([
                        'tanggal_keluar' => now()->toDateString(),
                        'status_hunian' => 'Tidak Aktif',
                    ]);

                    Kamar::where(
                        'id_kamar',
                        $hunianAktif->id_kamar
                    )->update([
                        'status_kamar' => 'Tersedia',
                    ]);
                }

                return;
            }

            // Jika penghuni aktif
            $kamarBaru = Kamar::findOrFail(
                $validated['id_kamar']
            );

            // Pastikan kamar baru tersedia
            if (
                (!$hunianAktif ||
                    $hunianAktif->id_kamar != $kamarBaru->id_kamar)
                && $kamarBaru->status_kamar !== 'Tersedia'
            ) {
                throw ValidationException::withMessages([
                    'id_kamar' =>
                        'Kamar yang dipilih sudah tidak tersedia.',
                ]);
            }

            $dataUser['status_akun'] = 'Aktif';

            $penghuni->user->update($dataUser);

            $penghuni->update([
                'alamat' => $validated['alamat'] ?? null,
                'status_tinggal' => 'Aktif',
            ]);

            // Jika penghuni sebelumnya tidak aktif
            // lalu diaktifkan kembali
            if (!$hunianAktif) {
                RiwayatHunian::create([
                    'id_penghuni' => $penghuni->id_penghuni,
                    'id_kamar' => $kamarBaru->id_kamar,
                    'tanggal_masuk' => now()->toDateString(),
                    'tanggal_keluar' => null,
                    'status_hunian' => 'Aktif',
                ]);

                $kamarBaru->update([
                    'status_kamar' => 'Terisi',
                ]);

                return;
            }

            // Jika penghuni pindah kamar
            if (
                $hunianAktif->id_kamar != $kamarBaru->id_kamar
            ) {
                $hunianAktif->update([
                    'tanggal_keluar' => now()->toDateString(),
                    'status_hunian' => 'Tidak Aktif',
                ]);

                Kamar::where(
                    'id_kamar',
                    $hunianAktif->id_kamar
                )->update([
                    'status_kamar' => 'Tersedia',
                ]);

                RiwayatHunian::create([
                    'id_penghuni' => $penghuni->id_penghuni,
                    'id_kamar' => $kamarBaru->id_kamar,
                    'tanggal_masuk' => now()->toDateString(),
                    'tanggal_keluar' => null,
                    'status_hunian' => 'Aktif',
                ]);

                $kamarBaru->update([
                    'status_kamar' => 'Terisi',
                ]);
            }
        });

        return redirect()
            ->route('penghuni.index')
            ->with(
                'success',
                'Data penghuni berhasil diperbarui.'
            );
    }

    public function destroy(Penghuni $penghuni)
    {
        //
    }
}