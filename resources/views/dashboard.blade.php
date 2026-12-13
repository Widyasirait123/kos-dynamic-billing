@extends('layouts.app')

@section('title', 'Dashboard Pemilik Kos')

@section('content')

    <div class="card">

        <h1>
            Selamat Datang, {{ auth()->user()->nama_kos }}
        </h1>

        <p class="text-muted">
            Berikut ringkasan pengelolaan rumah kos.
        </p>

    </div>

    <h2>Ringkasan</h2>

    <div class="menu-grid">

        <div class="menu-card">

            <h3>🏠 Kamar Terisi</h3>

            <h2>
                {{ $kamarTerisi }}
            </h2>

            <p class="text-muted">
                Kamar yang sedang ditempati.
            </p>

        </div>

        <div class="menu-card">

            <h3>🛏️ Kamar Tersedia</h3>

            <h2>
                {{ $kamarTersedia }}
            </h2>

            <p class="text-muted">
                Kamar yang masih tersedia.
            </p>

        </div>

        <div class="menu-card">

            <h3>📄 Tagihan Belum Lunas</h3>

            <h2>
                {{ $tagihanBelumLunas }}
            </h2>

            <p class="text-muted">
                Tagihan yang masih belum lunas.
            </p>

        </div>

        <div class="menu-card">

            <h3>💰 Total Tunggakan</h3>

            <h2>
                Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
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

            <div class="table-responsive">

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
                                    {{ $pembayaran->tagihan?->penghuni?->user?->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $pembayaran->tagihan
                                        ? \Carbon\Carbon::parse($pembayaran->tagihan->periode)
                                            ->locale('id')
                                            ->translatedFormat('F Y')
                                        : '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $pembayaran->tanggal_pembayaran
                                        ? $pembayaran->tanggal_pembayaran->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>

                                    @if ($pembayaran->status_pembayaran === 'Lunas')

                                        <span class="badge badge-success">
                                            Lunas
                                        </span>

                                    @elseif ($pembayaran->status_pembayaran === 'Menunggu Verifikasi')

                                        <span class="badge badge-warning">
                                            Menunggu Verifikasi
                                        </span>

                                    @elseif ($pembayaran->status_pembayaran === 'Ditolak')

                                        <span class="badge badge-danger">
                                            Ditolak
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            {{ $pembayaran->status_pembayaran }}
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