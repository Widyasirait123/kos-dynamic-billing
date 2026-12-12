@extends('layouts.app')

@section('title', 'Tambah Komponen Biaya')

@section('content')

    <div class="card form-card">

        <div class="form-header">

            <h1>Tambah Komponen Biaya</h1>

            <p class="text-muted">
                Tambahkan komponen biaya yang akan digunakan
                dalam perhitungan tagihan penghuni.
            </p>

        </div>


        <div class="form-info">
            Pilih jenis biaya sesuai dengan cara penggunaan
            komponen biaya pada setiap periode tagihan.
        </div>


        <form
            action="{{ route('komponen-biaya.store') }}"
            method="POST"
        >
            @csrf


            <div class="form-group">

                <label for="nama_komponen">
                    Nama Komponen
                </label>

                <input
                    type="text"
                    id="nama_komponen"
                    name="nama_komponen"
                    value="{{ old('nama_komponen') }}"
                    placeholder="Contoh: WiFi, Listrik, Air"
                    required
                >

            </div>


            <div class="form-group">

                <label for="jenis_biaya">
                    Jenis Biaya
                </label>

                <select
                    id="jenis_biaya"
                    name="jenis_biaya"
                    required
                >

                    <option value="">
                        -- Pilih Jenis Biaya --
                    </option>

                    <option
                        value="Tetap"
                        {{ old('jenis_biaya') === 'Tetap' ? 'selected' : '' }}
                    >
                        Tetap
                    </option>

                    <option
                        value="Berubah"
                        {{ old('jenis_biaya') === 'Berubah' ? 'selected' : '' }}
                    >
                        Berubah
                    </option>

                    <option
                        value="Kondisional"
                        {{ old('jenis_biaya') === 'Kondisional' ? 'selected' : '' }}
                    >
                        Kondisional
                    </option>

                </select>

                <p
                    class="text-muted"
                    style="margin-top: -8px; font-size: 13px;"
                >
                    Tetap untuk biaya dengan nominal tetap,
                    Berubah untuk biaya yang berbeda setiap periode,
                    dan Kondisional untuk biaya yang hanya digunakan
                    jika diperlukan.
                </p>

            </div>


            <div class="form-group">

                <label for="nominal_default">
                    Nominal Default
                </label>

                <input
                    type="number"
                    id="nominal_default"
                    name="nominal_default"
                    value="{{ old('nominal_default') }}"
                    min="0"
                    placeholder="Contoh: 40000"
                >

                <p
                    class="text-muted"
                    style="margin-top: -8px; font-size: 13px;"
                >
                    Isi nominal default untuk biaya Tetap.
                    Untuk biaya Berubah atau Kondisional dapat
                    dikosongkan karena nominal dapat ditentukan
                    saat membuat tagihan.
                </p>

            </div>


            <div class="form-group">

                <label for="status_komponen">
                    Status Komponen
                </label>

                <select
                    id="status_komponen"
                    name="status_komponen"
                    required
                >

                    <option
                        value="Aktif"
                        {{ old('status_komponen', 'Aktif') === 'Aktif' ? 'selected' : '' }}
                    >
                        Aktif
                    </option>

                    <option
                        value="Tidak Aktif"
                        {{ old('status_komponen') === 'Tidak Aktif' ? 'selected' : '' }}
                    >
                        Tidak Aktif
                    </option>

                </select>

            </div>


            <div class="form-actions">

                <button type="submit">
                    Simpan Komponen
                </button>

                <a
                    href="{{ route('komponen-biaya.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

@endsection