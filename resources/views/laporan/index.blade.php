@extends('layouts.app')

@section('title', 'Laporan Pembayaran dan Tunggakan')

@section('content')

<style>
    .laporan-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 10px;
    }

    .laporan-heading h2 {
        margin: 0;
    }

    .filter-periode {
        display: flex;
        align-items: center;
    }

    .filter-periode input[type="month"] {
        width: 180px;
        min-height: 40px;
        padding: 7px 10px;
        border: 1px solid #d5dce5;
        border-radius: 7px;
        background-color: #fff;
        color: #344054;
        font-size: 13px;
        cursor: pointer;
    }

    .filter-periode input[type="month"]:focus {
        outline: none;
        border-color: #315b91;
        box-shadow: 0 0 0 2px rgba(49, 91, 145, 0.12);
    }

    @media (max-width: 600px) {
        .laporan-heading {
            align-items: flex-start;
        }

        .filter-periode {
            width: 100%;
        }

        .filter-periode input[type="month"] {
            width: 100%;
        }
    }
</style>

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
            Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
        </h2>

    </div>

</div>

<div class="card">

    <div class="laporan-heading">

        <h2>Data Tunggakan</h2>

        <form action="{{ route('laporan.index') }}"
              method="GET"
              class="filter-periode">

            @if ($periodePembayaran)
                <input
                    type="hidden"
                    name="pembayaran_periode"
                    value="{{ $periodePembayaran }}"
                >
            @endif

            <input
                type="month"
                name="tunggakan_periode"
                value="{{ $periodeTunggakan ?? '' }}"
                aria-label="Pilih bulan dan tahun data tunggakan"
                title="Pilih bulan dan tahun data tunggakan"
                onchange="this.form.submit()"
            >

        </form>

    </div>

    <p class="text-muted">
        Daftar tagihan yang masih berstatus Belum Lunas
        atau Terlambat.
    </p>

    @if ($tunggakan->isEmpty())

        <div class="alert-success">
            Tidak ada tagihan yang belum lunas
            pada periode yang dipilih.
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

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->penghuni?->user?->nama ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->periode)
                                    ->locale('id')
                                    ->translatedFormat('F Y') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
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

    <div class="laporan-heading">

        <h2>Riwayat Pembayaran</h2>

        <form action="{{ route('laporan.index') }}"
              method="GET"
              class="filter-periode">

            @if ($periodeTunggakan)
                <input
                    type="hidden"
                    name="tunggakan_periode"
                    value="{{ $periodeTunggakan }}"
                >
            @endif

            <input
                type="month"
                name="pembayaran_periode"
                value="{{ $periodePembayaran ?? '' }}"
                aria-label="Pilih bulan dan tahun riwayat pembayaran"
                title="Pilih bulan dan tahun riwayat pembayaran"
                onchange="this.form.submit()"
            >

        </form>

    </div>

    <p class="text-muted">
        Riwayat pembayaran yang telah diunggah oleh penghuni
        pada setiap periode tagihan.
    </p>

    @if ($pembayaran->isEmpty())

        <p class="text-muted">
            Belum ada data pembayaran pada periode yang dipilih.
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

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->tagihan?->penghuni?->user?->nama ?? '-' }}
                            </td>

                            <td>
                                @if ($item->tagihan)

                                    {{ \Carbon\Carbon::parse($item->tagihan->periode)
                                        ->locale('id')
                                        ->translatedFormat('F Y') }}

                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pembayaran)
                                    ->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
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
