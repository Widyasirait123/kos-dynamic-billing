
@extends('layouts.app')

@section('title', 'Data Tagihan')

@section('content')

    <div class="card">
        <h1>Data Tagihan</h1>

        <p class="text-muted">
            Kelola dan lihat tagihan penghuni berdasarkan
            periode serta komponen biaya yang berlaku.
        </p>

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="actions">
            <a href="{{ route('tagihan.create') }}" class="btn">
                + Buat Tagihan
            </a>
        </div>
    </div>

    <div class="card">
        @if ($tagihan->isEmpty())
            <p class="text-muted">
                Belum ada data tagihan.
            </p>
        @else
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Penghuni</th>
                            <th>Periode</th>
                            <th>Tanggal Tagihan</th>
                            <th>Jatuh Tempo</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tagihan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->penghuni->user->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->periode)
                                        ->locale('id')
                                        ->translatedFormat('F Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_tagihan)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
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
                                    @php
                                        $pembayaranMenunggu = $item->pembayaran
                                            ->where('status_pembayaran', 'Menunggu Verifikasi')
                                            ->isNotEmpty();

                                        $bolehDiubah =
                                            $item->status_tagihan !== 'Lunas' &&
                                            !$pembayaranMenunggu;
                                    @endphp

                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <a
                                            href="{{ route('tagihan.show', $item->id_tagihan) }}"
                                            class="btn"
                                        >
                                            Detail
                                        </a>

                                        @if ($bolehDiubah)
                                            <a
                                                href="{{ route('tagihan.edit', $item->id_tagihan) }}"
                                                class="btn btn-secondary"
                                            >
                                                Ubah
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
