@extends('layouts.app')

@section('title', 'Ubah Tagihan')

@section('content')

    <div class="card">

        <div class="form-header">
            <h1>Ubah Tagihan</h1>

            <p class="text-muted">
                Perbaiki nominal komponen biaya pada tagihan.
            </p>
        </div>

        <div class="form-info">
            Penghuni dan periode tagihan tidak dapat diubah.
            Total tagihan akan dihitung ulang setelah perubahan disimpan.
        </div>

        <form
            action="{{ route('tagihan.update', $tagihan->id_tagihan) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Penghuni</label>

                <input
                    type="text"
                    value="{{ $tagihan->penghuni->user->nama }}"
                    readonly
                >
            </div>

            <div class="form-group">
                <label>Periode Tagihan</label>

                <input
                    type="month"
                    value="{{ $tagihan->periode->format('Y-m') }}"
                    readonly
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
                    value="{{ old(
                        'tanggal_tagihan',
                        $tagihan->tanggal_tagihan->format('Y-m-d')
                    ) }}"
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
                    value="{{ old(
                        'tanggal_jatuh_tempo',
                        $tagihan->tanggal_jatuh_tempo->format('Y-m-d')
                    ) }}"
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
                    Perbaiki nominal biaya berubah atau kondisional
                    apabila terdapat kesalahan input.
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

                            @php
                                $detailLama = $tagihan->detailTagihan
                                    ->firstWhere(
                                        'id_komponen',
                                        $komponen->id_komponen
                                    );

                                $nominalLama = $detailLama
                                    ? $detailLama->nominal
                                    : null;
                            @endphp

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
                                            readonly
                                            style="margin: 0;"
                                        >

                                    @else

                                        <input
                                            type="number"
                                            name="komponen[{{ $komponen->id_komponen }}]"
                                            value="{{ old(
                                                'komponen.' . $komponen->id_komponen,
                                                $nominalLama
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
                <strong>Catatan</strong>

                <div style="margin-top: 7px;">
                    Tagihan hanya dapat diubah selama belum lunas
                    dan tidak sedang menunggu verifikasi pembayaran.
                </div>
            </div>

            <div class="form-actions">

                <button type="submit">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route(
                        'tagihan.show',
                        $tagihan->id_tagihan
                    ) }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

@endsection