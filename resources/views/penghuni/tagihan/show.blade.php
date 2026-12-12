@extends('layouts.app')

@section('title', 'Detail Tagihan')

@section('content')

    @php
        $pembayaranTerakhir = $tagihan->pembayaran()
            ->with('verifikasiPembayaran')
            ->latest('id_pembayaran')
            ->first();
    @endphp


    <div class="card">

        <div class="form-header">

            <h1>Detail Tagihan</h1>

            <p class="text-muted">
                Informasi tagihan dan rincian biaya pada
                periode yang dipilih.
            </p>

        </div>


        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif


        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif


        @if ($errors->any())

            <div class="alert-error">

                <ul style="margin: 0; padding-left: 20px;">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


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
            Rincian komponen biaya yang digunakan dalam
            perhitungan tagihan pada periode ini.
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

                    @forelse ($tagihan->detailTagihan as $detail)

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

                    @empty

                        <tr>

                            <td colspan="4" class="text-muted">
                                Rincian tagihan belum tersedia.
                            </td>

                        </tr>

                    @endforelse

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

    </div>


    <div class="card">

        <h2>Pembayaran</h2>

        <p class="text-muted">
            Informasi pembayaran terakhir untuk tagihan ini.
        </p>


        @if ($pembayaranTerakhir)

            <div class="table-responsive">

                <table>

                    <tbody>

                        <tr>

                            <th>Status Pembayaran</th>

                            <td>

                                @if ($pembayaranTerakhir->status_pembayaran === 'Lunas')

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


                        <tr>

                            <th>Tanggal Upload</th>

                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $pembayaranTerakhir->tanggal_pembayaran
                                )->format('d-m-Y H:i') }}
                            </td>

                        </tr>


                        <tr>

                            <th>Jumlah Bayar</th>

                            <td>
                                Rp {{ number_format(
                                    $pembayaranTerakhir->jumlah_bayar,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                        </tr>


                        <tr>

                            <th>Bukti Pembayaran</th>

                            <td>

                                <a
                                    href="{{ asset(
                                        'storage/' .
                                        $pembayaranTerakhir->bukti_pembayaran
                                    ) }}"
                                    target="_blank"
                                    class="btn"
                                >
                                    Lihat Bukti
                                </a>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        @else

            <p class="text-muted">
                Belum ada bukti pembayaran yang diunggah.
            </p>

        @endif

    </div>


    @if ($tagihan->status_tagihan !== 'Lunas')

        @if (
            !$pembayaranTerakhir ||
            $pembayaranTerakhir->status_pembayaran === 'Ditolak'
        )

            <div class="card">

                <h2>Upload Bukti Pembayaran</h2>

                <p class="text-muted">
                    Unggah bukti pembayaran untuk tagihan ini.
                </p>


                @if (
                    $pembayaranTerakhir &&
                    $pembayaranTerakhir->status_pembayaran === 'Ditolak'
                )

                    <div class="alert-error">

                        <strong>
                            Pembayaran sebelumnya ditolak.
                        </strong>

                        @if (
                            $pembayaranTerakhir->verifikasiPembayaran &&
                            $pembayaranTerakhir
                                ->verifikasiPembayaran
                                ->catatan
                        )

                            <div style="margin-top: 7px;">

                                Catatan:
                                {{ $pembayaranTerakhir
                                    ->verifikasiPembayaran
                                    ->catatan }}

                            </div>

                        @endif

                    </div>

                @endif


                <form
                    action="{{ route(
                        'penghuni.pembayaran.store',
                        $tagihan->id_tagihan
                    ) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf


                    <div class="form-group">

                        <label for="bukti_pembayaran">
                            Bukti Pembayaran
                        </label>

                        <input
                            type="file"
                            id="bukti_pembayaran"
                            name="bukti_pembayaran"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required
                        >

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau PDF.
                            Maksimal 2 MB.
                        </small>

                    </div>


                    <div class="form-actions">

                        <button type="submit">
                            Upload Bukti Pembayaran
                        </button>

                    </div>

                </form>

            </div>


        @elseif (
            $pembayaranTerakhir->status_pembayaran ===
            'Menunggu Verifikasi'
        )

            <div class="card">

                <div class="form-info">
                    Bukti pembayaran sudah diunggah dan sedang
                    menunggu verifikasi dari pemilik kos.
                </div>

            </div>

        @endif

    @endif


    <div class="form-actions">

        <a
            href="{{ route('penghuni.dashboard') }}"
            class="btn btn-secondary"
        >
            Kembali
        </a>

    </div>

@endsection