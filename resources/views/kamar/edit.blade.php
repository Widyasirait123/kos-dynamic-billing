@extends('layouts.app')

@section('title', 'Ubah Data Kamar')

@section('content')

    <div class="card form-card">

        <div class="form-header">
            <h1>Ubah Data Kamar</h1>

            <p class="text-muted">
                Perbarui data kamar sesuai kebutuhan.
            </p>
        </div>


        <div class="form-info">
            Periksa kembali data kamar sebelum menyimpan perubahan.
        </div>


        <form action="{{ route('kamar.update', $kamar->id_kamar) }}" method="POST">
            @csrf
            @method('PUT')


            <div class="form-group">
                <label for="nomor_kamar">
                    Nomor Kamar
                </label>

                <input
                    type="text"
                    id="nomor_kamar"
                    name="nomor_kamar"
                    value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}"
                    required
                >
            </div>


            <div class="form-group">
                <label for="tipe_kamar">
                    Tipe Kamar
                </label>

                <input
                    type="text"
                    id="tipe_kamar"
                    name="tipe_kamar"
                    value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}"
                >
            </div>


            <div class="form-group">
                <label for="harga_sewa">
                    Harga Sewa
                </label>

                <input
                    type="number"
                    id="harga_sewa"
                    name="harga_sewa"
                    value="{{ old('harga_sewa', $kamar->harga_sewa) }}"
                    min="0"
                    required
                >
            </div>


            <div class="form-group">
                <label for="status_kamar">
                    Status Kamar
                </label>

                <select
                    id="status_kamar"
                    name="status_kamar"
                    required
                >

                    <option
                        value="Tersedia"
                        {{ old('status_kamar', $kamar->status_kamar) == 'Tersedia' ? 'selected' : '' }}
                    >
                        Tersedia
                    </option>

                    <option
                        value="Terisi"
                        {{ old('status_kamar', $kamar->status_kamar) == 'Terisi' ? 'selected' : '' }}
                    >
                        Terisi
                    </option>

                </select>
            </div>


            <div class="form-actions">

                <button type="submit">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('kamar.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

@endsection