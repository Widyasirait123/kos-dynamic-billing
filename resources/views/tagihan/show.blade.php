@extends('layouts.app')

@section('title', 'Detail Tagihan')

@section('content')

    <div class="card">

        <div class="form-header">

            <h1>Detail Tagihan</h1>

            <p class="text-muted">
                Informasi tagihan penghuni berdasarkan
                periode yang dipilih.
            </p>

        </div>


        <div class="table-responsive">

            <table>

                <tbody>

                    <tr>
                        <th>Nama Penghuni</th>

                        <td>
                            {{ $tagihan->penghuni->user->nama }}
                        </td>
                    </tr>


                    <tr>
                        <th>Periode</th>

                        <td>
                            {{ \Carbon\Carbon::parse($tagihan->periode)
                                ->locale('id')
                                ->translatedFormat('F Y') }}
                        </td>
                    </tr>


                    <tr>
                        <th>Tanggal Tagihan</th>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $tagihan->tanggal_tagihan
                            )->format('d-m-Y') }}
                        </td>
                    </tr>


                    <tr>
                        <th>Jatuh Tempo</th>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $tagihan->tanggal_jatuh_tempo
                            )->format('d-m-Y') }}
                        </td>
                    </tr>


                    <tr>
                        <th>Status Tagihan</th>

                        <td>

                            @if ($tagihan->status_tagihan === 'Lunas')

                                <span class="badge badge-success">
                                    Lunas
                                </span>

                            @elseif ($tagihan->status_tagihan === 'Terlambat')

                                <span class="badge badge-danger">
                                    Terlambat
                                </span>

                            @else

                                <span class="badge badge-warning">
                                    Belum Lunas
                                </span>

                            @endif

                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    <div class="card">

        <h2>Rincian Dynamic Billing</h2>

        <p class="text-muted">
            Total tagihan dihitung berdasarkan komponen biaya
            yang digunakan pada periode tersebut.
        </p>


        <div class="table-responsive">

            <table>

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Komponen Biaya</th>
                        <th>Jenis Biaya</th>
                        <th>Nominal</th>
                    </tr>

                </thead>


                <tbody>

                    @foreach ($tagihan->detailTagihan as $detail)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td>
                                {{ $detail->komponenBiaya->nama_komponen }}
                            </td>


                            <td>

                                @if ($detail->komponenBiaya->jenis_biaya === 'Tetap')

                                    <span class="badge badge-primary">
                                        Tetap
                                    </span>

                                @elseif ($detail->komponenBiaya->jenis_biaya === 'Berubah')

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
                                Rp {{ number_format(
                                    $detail->nominal,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>


                <tfoot>

                    <tr>

                        <th colspan="3">
                            Total Tagihan
                        </th>

                        <th>
                            Rp {{ number_format(
                                $tagihan->total_tagihan,
                                0,
                                ',',
                                '.'
                            ) }}
                        </th>

                    </tr>

                </tfoot>

            </table>

        </div>


        <div class="form-info" style="margin-top: 20px; margin-bottom: 0;">

            <strong>Perhitungan Tagihan</strong>

            <div style="margin-top: 7px;">
                Total tagihan diperoleh dari penjumlahan seluruh
                komponen biaya yang berlaku pada periode ini.
            </div>

        </div>

    </div>


    <div class="actions">

        <a
            href="{{ route('tagihan.index') }}"
            class="btn btn-secondary"
        >
            Kembali
        </a>

    </div>

@endsection