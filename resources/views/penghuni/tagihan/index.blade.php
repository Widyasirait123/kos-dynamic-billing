@extends('layouts.app')

@section('title', 'Tagihan Saya')

@section('content')

    <div class="card">

        <h1>Tagihan Saya</h1>

        <p class="text-muted">
            Lihat daftar tagihan berdasarkan periode,
            jatuh tempo, total tagihan, dan status tagihan.
        </p>

    </div>


    <div class="card">

        @if ($tagihan->isEmpty())

            <p class="text-muted">
                Belum ada tagihan.
            </p>

        @else

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Periode</th>
                            <th>Jatuh Tempo</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($tagihan as $item)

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
                                    {{ \Carbon\Carbon::parse(
                                        $item->tanggal_jatuh_tempo
                                    )->format('d-m-Y') }}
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

                                    <a
                                        href="{{ route(
                                            'penghuni.tagihan.show',
                                            $item->id_tagihan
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