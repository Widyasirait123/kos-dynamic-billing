
@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@section('content')

    <div class="card">

        <h1>
            Selamat Datang, {{ auth()->user()->nama }}
        </h1>

        <p class="text-muted">
            Lihat informasi tagihan dan pembayaran
            rumah kos Anda.
        </p>

    </div>

    <div class="card" style="margin-top: 25px;">

        <h2>Informasi Tagihan Bulan Ini</h2>

        @php
            $tagihanBulanIni = \App\Models\Tagihan::whereHas('penghuni', function ($query) {
                $query->where('id_user', auth()->id());
            })
            ->whereMonth('periode', now()->month)
            ->whereYear('periode', now()->year)
            ->latest('periode')
            ->first();
        @endphp

        @if ($tagihanBulanIni)

            <div style="margin-top: 15px;">

                <p class="text-muted">
                    Periode Tagihan:
                    <strong>
                        {{ \Carbon\Carbon::parse($tagihanBulanIni->periode)->translatedFormat('F Y') }}
                    </strong>
                </p>

                <p class="text-muted">
                    Total Tagihan:
                </p>

                <h2 style="margin-top: 5px;">
                    Rp {{ number_format($tagihanBulanIni->total_tagihan, 0, ',', '.') }}
                </h2>

                <p>
                    Status Tagihan:

                    @if ($tagihanBulanIni->status_tagihan == 'Lunas')
                        <span class="badge badge-success">Lunas</span>
                    @elseif ($tagihanBulanIni->status_tagihan == 'Terlambat')
                        <span class="badge badge-danger">Terlambat</span>
                    @else
                        <span class="badge badge-warning">
                            {{ $tagihanBulanIni->status_tagihan }}
                        </span>
                    @endif

                </p>

                <a href="{{ route('penghuni.tagihan.index') }}"
                   class="btn btn-primary"
                   style="display: inline-block; margin-top: 10px;">
                    Lihat Tagihan Saya
                </a>

            </div>

        @else

            <p class="text-muted">
                Belum ada tagihan untuk bulan ini.
            </p>

        @endif

    </div>

    <div class="card" style="margin-top: 25px;">

        <h2>Informasi Pembayaran</h2>

        <p class="text-muted">
            Pembayaran dilakukan dengan mengunggah bukti
            pembayaran pada tagihan yang belum lunas.
            Bukti pembayaran akan diverifikasi oleh
            Pemilik Kos.
        </p>

    </div>

@endsection
