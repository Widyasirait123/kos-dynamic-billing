@extends('layouts.app')

@section('title', 'Tambah Penghuni')

@section('content')

    <div class="card form-card">

        <div class="form-header">

            <h1>Tambah Penghuni</h1>

            <p class="text-muted">
                Masukkan data penghuni baru dan pilih kamar yang akan ditempati.
            </p>

        </div>

        <div class="form-info">
            Akun Penghuni akan dibuat otomatis dari data email dan password
            yang dimasukkan pada form ini.
        </div>

        <form action="{{ route('penghuni.store') }}" method="POST">
            @csrf

            <div class="form-group">

                <label for="nama">
                    Nama Penghuni
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama penghuni"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Contoh: penghuni@email.com"
                    required
                >

            </div>

            <div class="form-group">

                <label for="no_hp">
                    No. HP
                </label>

                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    placeholder="Contoh: 081234567890"
                    required
                >

            </div>

            <div class="form-group">

                <label for="alamat">
                    Alamat
                </label>

                <textarea
                    id="alamat"
                    name="alamat"
                    rows="3"
                    placeholder="Masukkan alamat penghuni"
                >{{ old('alamat') }}</textarea>

            </div>

            <div class="form-group">

                <label for="id_kamar">
                    Kamar
                </label>

                <select
                    id="id_kamar"
                    name="id_kamar"
                    required
                >

                    <option value="">
                        -- Pilih Kamar --
                    </option>

                    @foreach ($kamar as $item)

                        <option
                            value="{{ $item->id_kamar }}"
                            {{ old('id_kamar') == $item->id_kamar ? 'selected' : '' }}
                        >
                            {{ $item->nomor_kamar }}
                            -
                            Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}
                        </option>

                    @endforeach

                </select>

            </div>

            @if ($kamar->isEmpty())

                <div class="alert-error">
                    Belum ada kamar yang tersedia.
                    Tambahkan kamar atau kosongkan kamar yang masih
                    berstatus Terisi terlebih dahulu.
                </div>

            @endif

            <div class="form-group">

                <label for="tanggal_masuk">
                    Tanggal Masuk
                </label>

                <input
                    type="date"
                    id="tanggal_masuk"
                    name="tanggal_masuk"
                    value="{{ old('tanggal_masuk') }}"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">
                    Password Akun Penghuni
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    placeholder="Minimal 8 karakter"
                    required
                >

                <p class="text-muted" style="margin-top: -8px; font-size: 13px;">
                    Password digunakan Penghuni untuk login ke sistem.
                </p>

            </div>

            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    placeholder="Masukkan kembali password"
                    required
                >

            </div>

            <div class="form-actions">

                <button
                    type="submit"
                    {{ $kamar->isEmpty() ? 'disabled' : '' }}
                >
                    Simpan Penghuni
                </button>

                <a
                    href="{{ route('penghuni.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

@endsection