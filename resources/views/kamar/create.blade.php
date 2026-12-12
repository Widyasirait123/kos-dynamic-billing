@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')

    <div class="card form-card">

        <div class="form-header">

            <h1>Tambah Kamar</h1>

            <p class="text-muted">
                Masukkan data kamar yang akan ditambahkan.
            </p>

        </div>


        <div class="form-info">
            Lengkapi data kamar dengan benar sebelum menyimpan.
        </div>


        <form action="{{ route('kamar.store') }}" method="POST">
            @csrf

            <div class="form-group">

                <label for="nomor_kamar">
                    Nomor Kamar
                </label>

                <input
                    type="text"
                    id="nomor_kamar"
                    name="nomor_kamar"
                    value="{{ old('nomor_kamar') }}"
                    placeholder="Contoh: A01"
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
                    value="{{ old('tipe_kamar') }}"
                    placeholder="Contoh: Standard"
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
                    value="{{ old('harga_sewa') }}"
                    placeholder="Contoh: 800000"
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
                        {{ old('status_kamar', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}
                    >
                        Tersedia
                    </option>

                    <option
                        value="Terisi"
                        {{ old('status_kamar') == 'Terisi' ? 'selected' : '' }}
                    >
                        Terisi
                    </option>

                </select>

            </div>


            <div class="form-actions">

                <button type="submit">
                    Simpan Kamar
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