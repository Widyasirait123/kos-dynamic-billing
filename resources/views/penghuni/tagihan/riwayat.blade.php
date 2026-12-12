@extends('layouts.app')

@section('title', 'Riwayat Tagihan dan Pembayaran')

@section('content')

    <div class="card">

        <h1>Riwayat Tagihan dan Pembayaran</h1>

        <p class="text-muted">
            Lihat riwayat tagihan dan pembayaran dari setiap
            periode.
        </p>

    </div>


    <div class="card">

        @if ($tagihan->isEmpty())

            <p class="text-muted">
                Belum ada riwayat tagihan dan pembayaran.
            </p>

        @else

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Periode</th>
                            <th>Total Tagihan</th>
                            <th>Status Tagihan</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Jumlah Bayar</th>
                            <th>Status Pembayaran</th>
                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($tagihan as $item)

                            @php
                                $pembayaranTerakhir = $item->pembayaran
                                    ->sortByDesc('id_pembayaran')
                                    ->first();
                            @endphp

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>
                                    {{ \Carbon\Carbon::parse($item->periode)
                                        ->locale('id')
                                        ->translatedFormat('F Y') }}
                                </td>


                                <td>
                                    Rp {{ number_format(
                                        $item->total_tagihan,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>


                                <td>

                                    @if ($item->status_tagihan === 'Lunas')

                                        <span class="badge badge-success">
                                            Lunas
                                        </span>

                                    @elseif ($item->status_tagihan === 'Terlambat')

                                        <span class="badge badge-danger">
                                            Terlambat
                                        </span>

                                    @else

                                        <span class="badge badge-warning">
                                            Belum Lunas
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    @if ($pembayaranTerakhir)

                                        {{ \Carbon\Carbon::parse(
                                            $pembayaranTerakhir->tanggal_pembayaran
                                        )->format('d-m-Y H:i') }}

                                    @else

                                        -

                                    @endif

                                </td>


                                <td>

                                    @if ($pembayaranTerakhir)

                                        Rp {{ number_format(
                                            $pembayaranTerakhir->jumlah_bayar,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    @else

                                        -

                                    @endif

                                </td>


                                <td>

                                    @if (!$pembayaranTerakhir)

                                        <span class="badge badge-secondary">
                                            Belum Dibayar
                                        </span>


                                    @elseif ($pembayaranTerakhir->status_pembayaran === 'Lunas')

                                        <span class="badge badge-success">
                                            Lunas
                                        </span>


                                    @elseif ($pembayaranTerakhir->status_pembayaran === 'Menunggu Verifikasi')

                                        <span class="badge badge-warning">
                                            Menunggu Verifikasi
                                        </span>


                                    @elseif ($pembayaranTerakhir->status_pembayaran === 'Ditolak')

                                        <span class="badge badge-danger">
                                            Ditolak
                                        </span>


                                    @else

                                        <span class="badge badge-secondary">
                                            {{ $pembayaranTerakhir->status_pembayaran }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

@endsection