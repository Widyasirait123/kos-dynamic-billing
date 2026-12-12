@extends('layouts.app')

@section('title', 'Ubah Komponen Biaya')

@section('content')

<div class="card form-card">

    <div class="form-header">
        <h1>Ubah Komponen Biaya</h1>

        <p class="text-muted">
            Perbarui jenis, nominal, atau status komponen biaya
            sesuai kebutuhan.
        </p>
    </div>

    <div class="form-info">
        Perubahan komponen biaya akan digunakan pada pembuatan
        tagihan berikutnya. Data tagihan yang sudah dibuat tetap
        menggunakan nominal yang telah tersimpan.
    </div>

    <form
        action="{{ route('komponen-biaya.update', $komponenBiaya->id_komponen) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="form-group">

            <label for="nama_komponen">
                Nama Komponen
            </label>

            <input
                type="text"
                id="nama_komponen"
                name="nama_komponen"
                value="{{ old('nama_komponen', $komponenBiaya->nama_komponen) }}"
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

                <option
                    value="Tetap"
                    {{ old('jenis_biaya', $komponenBiaya->jenis_biaya) === 'Tetap' ? 'selected' : '' }}
                >
                    Tetap
                </option>

                <option
                    value="Berubah"
                    {{ old('jenis_biaya', $komponenBiaya->jenis_biaya) === 'Berubah' ? 'selected' : '' }}
                >
                    Berubah
                </option>

                <option
                    value="Kondisional"
                    {{ old('jenis_biaya', $komponenBiaya->jenis_biaya) === 'Kondisional' ? 'selected' : '' }}
                >
                    Kondisional
                </option>

            </select>

            <p
                class="text-muted"
                style="margin-top: -8px; font-size: 13px;"
            >
                Tetap untuk nominal tetap, Berubah untuk nominal
                yang berbeda setiap periode, dan Kondisional untuk
                biaya yang digunakan jika diperlukan.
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
                value="{{ old('nominal_default', $komponenBiaya->nominal_default) }}"
                min="0"
                placeholder="Contoh: 40000"
            >

            <p
                class="text-muted"
                style="margin-top: -8px; font-size: 13px;"
            >
                Untuk biaya Berubah atau Kondisional,
                nominal dapat dikosongkan jika nilainya
                ditentukan saat pembuatan tagihan.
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
                    {{ old('status_komponen', $komponenBiaya->status_komponen) === 'Aktif' ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="Tidak Aktif"
                    {{ old('status_komponen', $komponenBiaya->status_komponen) === 'Tidak Aktif' ? 'selected' : '' }}
                >
                    Tidak Aktif
                </option>

            </select>

            <p
                class="text-muted"
                style="margin-top: -8px; font-size: 13px;"
            >
                Komponen Tidak Aktif tidak digunakan
                pada pembuatan tagihan baru.
            </p>

        </div>

        <div class="form-actions">

            <button type="submit">
                Simpan Perubahan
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