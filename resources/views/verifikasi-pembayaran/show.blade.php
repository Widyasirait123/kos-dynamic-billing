@extends('layouts.app')

@section('title', 'Detail Verifikasi Pembayaran')

@section('content')

    <div class="card">

        <div class="form-header">

            <h1>Detail Verifikasi Pembayaran</h1>

            <p class="text-muted">
                Periksa informasi dan bukti pembayaran yang
                telah diunggah oleh penghuni.
            </p>

        </div>


        <div class="table-responsive">

            <table>

                <tbody>

                    <tr>
                        <th>Nama Penghuni</th>

                        <td>
                            {{ $pembayaran->tagihan->penghuni->user->nama }}
                        </td>
                    </tr>


                    <tr>
                        <th>Periode</th>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $pembayaran->tagihan->periode
                            )
                            ->locale('id')
                            ->translatedFormat('F Y') }}
                        </td>
                    </tr>


                    <tr>
                        <th>Jumlah Bayar</th>

                        <td>
                            <strong>
                                Rp {{ number_format(
                                    $pembayaran->jumlah_bayar,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </strong>
                        </td>
                    </tr>


                    <tr>
                        <th>Tanggal Pembayaran</th>

                        <td>
                            {{ \Carbon\Carbon::parse(
                                $pembayaran->tanggal_pembayaran
                            )->format('d-m-Y H:i') }}
                        </td>
                    </tr>


                    <tr>
                        <th>Status Pembayaran</th>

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


                    <tr>
                        <th>Bukti Pembayaran</th>

                        <td>

                            <a
                                href="{{ asset(
                                    'storage/' .
                                    $pembayaran->bukti_pembayaran
                                ) }}"
                                target="_blank"
                                class="btn"
                            >
                                Lihat Bukti Pembayaran
                            </a>

                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    @if ($pembayaran->status_pembayaran === 'Menunggu Verifikasi')

        <div class="card">

            <h2>Verifikasi Pembayaran</h2>

            <p class="text-muted">
                Pastikan jumlah dan bukti pembayaran telah
                diperiksa sebelum melakukan verifikasi.
            </p>


            <div class="form-info">

                <strong>Sebelum menerima pembayaran</strong>

                <div style="margin-top: 7px;">
                    Buka bukti pembayaran dan pastikan pembayaran
                    sesuai dengan tagihan penghuni.
                </div>

            </div>


            <form
                action="{{ route(
                    'verifikasi-pembayaran.terima',
                    $pembayaran->id_pembayaran
                ) }}"
                method="POST"
            >

                @csrf

                <div class="form-actions">

                    <button type="submit">
                        Terima Pembayaran
                    </button>

                </div>

            </form>

        </div>


        <div class="card">

            <div class="form-header">

                <h2>Tolak Pembayaran</h2>

                <p class="text-muted">
                    Berikan catatan agar penghuni mengetahui
                    alasan pembayaran ditolak.
                </p>

            </div>


            <form
                action="{{ route(
                    'verifikasi-pembayaran.tolak',
                    $pembayaran->id_pembayaran
                ) }}"
                method="POST"
            >

                @csrf


                <div class="form-group">

                    <label for="catatan">
                        Catatan Penolakan
                    </label>

                    <textarea
                        id="catatan"
                        name="catatan"
                        rows="4"
                        required
                        placeholder="Contoh: Bukti pembayaran tidak terlihat jelas."
                    >{{ old('catatan') }}</textarea>

                </div>


                <div class="form-actions">

                    <button
                        type="submit"
                        class="btn-danger"
                    >
                        Tolak Pembayaran
                    </button>

                </div>

            </form>

        </div>


    @else

        <div class="card">

            <h2>Hasil Verifikasi</h2>

            <p class="text-muted">
                Informasi hasil verifikasi pembayaran oleh
                Pemilik Kos.
            </p>


            @if ($pembayaran->verifikasiPembayaran)

                <div class="table-responsive">

                    <table>

                        <tbody>

                            <tr>

                                <th>Status Verifikasi</th>

                                <td>

                                    @if (
                                        $pembayaran
                                            ->verifikasiPembayaran
                                            ->status_verifikasi === 'Diterima'
                                    )

                                        <span class="badge badge-success">
                                            Diterima
                                        </span>

                                    @elseif (
                                        $pembayaran
                                            ->verifikasiPembayaran
                                            ->status_verifikasi === 'Ditolak'
                                    )

                                        <span class="badge badge-danger">
                                            Ditolak
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            {{ $pembayaran
                                                ->verifikasiPembayaran
                                                ->status_verifikasi }}
                                        </span>

                                    @endif

                                </td>

                            </tr>


                            <tr>

                                <th>Tanggal Verifikasi</th>

                                <td>
                                    {{ \Carbon\Carbon::parse(
                                        $pembayaran
                                            ->verifikasiPembayaran
                                            ->tanggal_verifikasi
                                    )->format('d-m-Y H:i') }}
                                </td>

                            </tr>


                            @if ($pembayaran->verifikasiPembayaran->catatan)

                                <tr>

                                    <th>Catatan</th>

                                    <td>
                                        {{ $pembayaran
                                            ->verifikasiPembayaran
                                            ->catatan }}
                                    </td>

                                </tr>

                            @endif

                        </tbody>

                    </table>

                </div>


                @if (
                    $pembayaran
                        ->verifikasiPembayaran
                        ->status_verifikasi === 'Diterima'
                )

                    <div
                        class="alert-success"
                        style="margin-top: 20px;"
                    >
                        Pembayaran telah diterima dan status
                        tagihan telah menjadi Lunas.
                    </div>

                @endif


            @else

                <p class="text-muted">
                    Data verifikasi belum tersedia.
                </p>

            @endif

        </div>

    @endif


    <div class="actions">

        <a
            href="{{ route('verifikasi-pembayaran.index') }}"
            class="btn btn-secondary"
        >
            Kembali
        </a>

    </div>

@endsection