@extends('layouts.app')

@section('title', 'Buat Tagihan')

@section('content')

    <div class="card">

        <div class="form-header">
            <h1>Buat Tagihan</h1>

            <p class="text-muted">
                Buat tagihan penghuni berdasarkan komponen biaya
                dengan metode Dynamic Billing.
            </p>
        </div>


        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif


        @if ($errors->any())
            <div class="alert-error">
                <strong>Data belum dapat disimpan.</strong>

                <ul style="margin-bottom: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form
            action="{{ route('tagihan.store') }}"
            method="POST"
        >
            @csrf


            <div class="form-group">

                <label for="id_penghuni">
                    Penghuni
                </label>

                <select
                    name="id_penghuni"
                    id="id_penghuni"
                    required
                >
                    <option value="">
                        -- Pilih Penghuni --
                    </option>

                    @foreach ($penghuni as $item)

                        <option
                            value="{{ $item->id_penghuni }}"
                            {{ old('id_penghuni') == $item->id_penghuni ? 'selected' : '' }}
                        >
                            {{ $item->user->nama }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="form-group">

                <label for="periode">
                    Periode Tagihan
                </label>

                <input
                    type="month"
                    id="periode"
                    name="periode"
                    value="{{ old('periode') }}"
                    required
                >

            </div>


            <div class="form-group">

                <label for="tanggal_tagihan">
                    Tanggal Tagihan
                </label>

                <input
                    type="date"
                    id="tanggal_tagihan"
                    name="tanggal_tagihan"
                    value="{{ old('tanggal_tagihan') }}"
                    required
                >

            </div>


            <div class="form-group">

                <label for="tanggal_jatuh_tempo">
                    Tanggal Jatuh Tempo
                </label>

                <input
                    type="date"
                    id="tanggal_jatuh_tempo"
                    name="tanggal_jatuh_tempo"
                    value="{{ old('tanggal_jatuh_tempo') }}"
                    required
                >

            </div>


            <div
                style="
                    margin-top: 25px;
                    padding-top: 22px;
                    border-top: 1px solid #e2e8f0;
                "
            >

                <h2>Komponen Dynamic Billing</h2>

                <p class="text-muted">
                    Biaya tetap dihitung otomatis.
                    Masukkan nominal biaya berubah dan kondisional
                    sesuai penggunaan pada periode tagihan.
                </p>

            </div>


            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Komponen</th>
                            <th>Jenis Biaya</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($komponenBiaya as $komponen)

                            <tr>

                                <td>
                                    <strong>
                                        {{ $komponen->nama_komponen }}
                                    </strong>
                                </td>

                                <td>

                                    @if ($komponen->jenis_biaya === 'Tetap')

                                        <span class="badge badge-primary">
                                            Tetap
                                        </span>

                                    @elseif ($komponen->jenis_biaya === 'Berubah')

                                        <span class="badge badge-warning">
                                            Berubah
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            Kondisional
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if ($komponen->nama_komponen === 'Sewa Kamar')

                                        <span class="text-muted">
                                            Otomatis sesuai harga sewa kamar
                                        </span>

                                    @elseif ($komponen->jenis_biaya === 'Tetap')

                                        <input
                                            type="number"
                                            value="{{ $komponen->nominal_default }}"
                                            min="0"
                                            readonly
                                            style="margin: 0;"
                                        >

                                    @else

                                        <input
                                            type="number"
                                            name="komponen[{{ $komponen->id_komponen }}]"
                                            value="{{ old(
                                                'komponen.' . $komponen->id_komponen
                                            ) }}"
                                            min="0"
                                            placeholder="Masukkan nominal"
                                            style="margin: 0;"
                                        >

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            <div
                class="form-info"
                style="margin-top: 20px;"
            >

                <strong>Perhitungan Dynamic Billing</strong>

                <div style="margin-top: 7px;">
                    Total tagihan dihitung dari seluruh komponen biaya
                    yang berlaku pada periode tersebut.
                </div>

            </div>


            <div class="form-actions">

                <button type="submit">
                    Buat Tagihan
                </button>

                <a
                    href="{{ route('tagihan.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

@endsection