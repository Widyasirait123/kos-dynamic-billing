@extends('layouts.app')

@section('title', 'Laporan Pembayaran dan Tunggakan')

@section('content')

    <div class="card">

        <h1>Laporan Pembayaran dan Tunggakan</h1>

        <p class="text-muted">
            Lihat ringkasan tunggakan serta riwayat pembayaran
            penghuni berdasarkan periode tagihan.
        </p>

    </div>


    <div class="card">

        <h2>Ringkasan Tunggakan</h2>

        <p class="text-muted">
            Total seluruh tagihan penghuni yang belum lunas.
        </p>

        <div class="form-info" style="margin-bottom: 0;">

            <span class="text-muted">
                Total Tunggakan
            </span>

            <h2 style="margin: 6px 0 0 0;">
                Rp {{ number_format(
                    $totalTunggakan,
                    0,
                    ',',
                    '.'
                ) }}
            </h2>

        </div>

    </div>


    <div class="card">

        <h2>Data Tunggakan</h2>

        <p class="text-muted">
            Daftar tagihan yang masih berstatus Belum Lunas
            atau Terlambat.
        </p>


        @if ($tunggakan->isEmpty())

            <div class="alert-success">
                Tidak ada tagihan yang belum lunas.
            </div>

        @else

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Penghuni</th>
                            <th>Periode</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($tunggakan as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>
                                    {{ $item->penghuni->user->nama }}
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

                                    @if ($item->status_tagihan === 'Terlambat')

                                        <span class="badge badge-danger">
                                            Terlambat
                                        </span>

                                    @elseif ($item->status_tagihan === 'Belum Lunas')

                                        <span class="badge badge-warning">
                                            Belum Lunas
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            {{ $item->status_tagihan }}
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


    <div class="card">

        <h2>Riwayat Pembayaran</h2>

        <p class="text-muted">
            Riwayat pembayaran yang telah diunggah oleh penghuni
            pada setiap periode tagihan.
        </p>


        @if ($pembayaran->isEmpty())

            <p class="text-muted">
                Belum ada data pembayaran.
            </p>

        @else

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Penghuni</th>
                            <th>Periode</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Jumlah Bayar</th>
                            <th>Status Pembayaran</th>
                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($pembayaran as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>
                                    {{ $item->tagihan->penghuni->user->nama }}
                                </td>


                                <td>
                                    {{ \Carbon\Carbon::parse(
                                        $item->tagihan->periode
                                    )
                                    ->locale('id')
                                    ->translatedFormat('F Y') }}
                                </td>


                                <td>
                                    {{ \Carbon\Carbon::parse(
                                        $item->tanggal_pembayaran
                                    )->format('d-m-Y H:i') }}
                                </td>


                                <td>
                                    Rp {{ number_format(
                                        $item->jumlah_bayar,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>


                                <td>

                                    @if ($item->status_pembayaran === 'Lunas')

                                        <span class="badge badge-success">
                                            Lunas
                                        </span>

                                    @elseif ($item->status_pembayaran === 'Menunggu Verifikasi')

                                        <span class="badge badge-warning">
                                            Menunggu Verifikasi
                                        </span>

                                    @elseif ($item->status_pembayaran === 'Ditolak')

                                        <span class="badge badge-danger">
                                            Ditolak
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            {{ $item->status_pembayaran }}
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