@extends('layouts.app')

@section('title', 'Ubah Data Penghuni')

@section('content')

    <div class="card form-card">

        <div class="form-header">

            <h1>Ubah Data Penghuni</h1>

            <p class="text-muted">
                Perbarui data penghuni, kamar, status tinggal,
                atau password akun jika diperlukan.
            </p>

        </div>


        <div class="form-info">
            Perubahan kamar dan status tinggal akan memengaruhi
            data hunian serta status kamar penghuni.
        </div>


        <form
            action="{{ route('penghuni.update', $penghuni->id_penghuni) }}"
            method="POST"
        >
            @csrf
            @method('PUT')


            <div class="form-group">

                <label for="nama">
                    Nama Penghuni
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $penghuni->user->nama) }}"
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
                    value="{{ old('email', $penghuni->user->email) }}"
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
                    value="{{ old('no_hp', $penghuni->user->no_hp) }}"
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
                >{{ old('alamat', $penghuni->alamat) }}</textarea>

            </div>


            <div class="form-group">

                <label for="id_kamar">
                    Kamar
                </label>

                <select
                    id="id_kamar"
                    name="id_kamar"
                >

                    <option value="">
                        -- Pilih Kamar --
                    </option>

                    @foreach ($kamar as $item)

                        <option
                            value="{{ $item->id_kamar }}"
                            {{ old('id_kamar', $hunianAktif?->id_kamar) == $item->id_kamar ? 'selected' : '' }}
                        >
                            {{ $item->nomor_kamar }}
                            -
                            Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}
                        </option>

                    @endforeach

                </select>

                <p
                    class="text-muted"
                    style="margin-top: -8px; font-size: 13px;"
                >
                    Pilih kamar jika penghuni berstatus Aktif.
                </p>

            </div>


            <div class="form-group">

                <label for="status_tinggal">
                    Status Tinggal
                </label>

                <select
                    id="status_tinggal"
                    name="status_tinggal"
                    required
                >

                    <option
                        value="Aktif"
                        {{ old('status_tinggal', $penghuni->status_tinggal) === 'Aktif' ? 'selected' : '' }}
                    >
                        Aktif
                    </option>

                    <option
                        value="Tidak Aktif"
                        {{ old('status_tinggal', $penghuni->status_tinggal) === 'Tidak Aktif' ? 'selected' : '' }}
                    >
                        Tidak Aktif
                    </option>

                </select>

                <p
                    class="text-muted"
                    style="margin-top: -8px; font-size: 13px;"
                >
                    Jika status diubah menjadi Tidak Aktif,
                    akun penghuni akan dinonaktifkan dan kamar
                    akan tersedia kembali.
                </p>

            </div>


            <div class="form-group">

                <label for="password">
                    Password Baru
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    placeholder="Minimal 8 karakter"
                >

                <p
                    class="text-muted"
                    style="margin-top: -8px; font-size: 13px;"
                >
                    Kosongkan jika password tidak ingin diubah.
                </p>

            </div>


            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    placeholder="Masukkan kembali password baru"
                >

            </div>


            <div class="form-actions">

                <button type="submit">
                    Simpan Perubahan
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