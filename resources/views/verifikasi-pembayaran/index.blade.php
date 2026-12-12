@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')

    <div class="card">

        <h1>Verifikasi Pembayaran</h1>

        <p class="text-muted">
            Periksa pembayaran yang telah diunggah oleh penghuni
            dan lihat status verifikasinya.
        </p>

    </div>


    <div class="card">

        @if ($pembayaran->isEmpty())

            <p class="text-muted">
                Belum ada pembayaran yang perlu diverifikasi.
            </p>

        @else

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama Penghuni</th>
                            <th>Periode</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Jumlah Bayar</th>
                            <th>Status</th>
                            <th>Aksi</th>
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


                                <td>

                                    <a
                                        href="{{ route(
                                            'verifikasi-pembayaran.show',
                                            $item->id_pembayaran
                                        ) }}"
                                        class="btn"
                                    >
                                        Detail
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

@endsection