@extends('layouts.app')

@section('title', 'Dashboard Pemilik Kos')

@section('content')

    <div class="card">

        <h1>
            Selamat Datang, {{ auth()->user()->nama }}
        </h1>

        <p class="text-muted">
            Berikut ringkasan pengelolaan rumah kos.
        </p>

    </div>


    <h2>Ringkasan</h2>

    <div class="menu-grid">

        <div class="menu-card">

            <h3>🏠 Kamar Terisi</h3>

            <h2>{{ $kamarTerisi }}</h2>

            <p class="text-muted">
                Kamar yang sedang ditempati.
            </p>

        </div>


        <div class="menu-card">

            <h3>🛏️ Kamar Tersedia</h3>

            <h2>{{ $kamarTersedia }}</h2>

            <p class="text-muted">
                Kamar yang masih tersedia.
            </p>

        </div>


        <div class="menu-card">

            <h3>📄 Tagihan Belum Lunas</h3>

            <h2>{{ $tagihanBelumLunas }}</h2>

            <p class="text-muted">
                Tagihan yang masih belum lunas.
            </p>

        </div>


        <div class="menu-card">

            <h3>💰 Total Tunggakan</h3>

            <h2>
                Rp{{ number_format($totalTunggakan, 0, ',', '.') }}
            </h2>

            <p class="text-muted">
                Total tagihan yang belum dilunasi.
            </p>

        </div>

    </div>


    <div class="card" style="margin-top: 25px;">

        <h2>Ringkasan Pembayaran Terbaru</h2>

        @if ($pembayaranTerbaru->isEmpty())

            <p class="text-muted">
                Belum ada data pembayaran.
            </p>

        @else

            <div style="overflow-x: auto;">

                <table>

                    <thead>
                        <tr>
                            <th>Penghuni</th>
                            <th>Periode</th>
                            <th>Jumlah Bayar</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($pembayaranTerbaru as $pembayaran)

                            <tr>

                                <td>
                                    {{ $pembayaran->tagihan->penghuni->user->nama ?? '-' }}
                                </td>

                                <td>
                                    @php
                                        $bulan = [
                                            1 => 'Januari',
                                            2 => 'Februari',
                                            3 => 'Maret',
                                            4 => 'April',
                                            5 => 'Mei',
                                            6 => 'Juni',
                                            7 => 'Juli',
                                            8 => 'Agustus',
                                            9 => 'September',
                                            10 => 'Oktober',
                                            11 => 'November',
                                            12 => 'Desember',
                                        ];

                                        $periode = $pembayaran->tagihan->periode;
                                    @endphp

                                    {{ $periode
                                        ? $bulan[$periode->month] . ' ' . $periode->year
                                        : '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $pembayaran->tanggal_pembayaran
                                        ? $pembayaran->tanggal_pembayaran->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $pembayaran->status_pembayaran }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

@endsection