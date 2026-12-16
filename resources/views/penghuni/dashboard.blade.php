@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@section('content')

    <div class="card">
        <h1>
            Selamat Datang, {{ auth()->user()->nama }}
        </h1>

        <p class="text-muted">
            Lihat informasi tagihan dan pembayaran rumah kos
            melalui halaman dashboard ini.
        </p>
    </div>

    {{-- Informasi Tagihan Bulan Ini --}}
    <div class="card" style="margin-top: 25px;">

        <h2>Informasi Tagihan Bulan Ini</h2>

        @if ($tagihanBulanIni)

            <h3 style="font-size: 28px; margin: 15px 0;">
                Rp {{ number_format($tagihanBulanIni->total_tagihan, 0, ',', '.') }}
            </h3>

            <p>
                Periode:
                {{ $tagihanBulanIni->periode->translatedFormat('F Y') }}
            </p>

            @php
                $warnaStatus = [
                    'Lunas' => [
                        'background' => '#dcfce7',
                        'color' => '#166534',
                    ],
                    'Belum Lunas' => [
                        'background' => '#fef3c7',
                        'color' => '#92400e',
                    ],
                    'Terlambat' => [
                        'background' => '#fee2e2',
                        'color' => '#991b1b',
                    ],
                ];

                $status = $tagihanBulanIni->status_tagihan;

                $warna = $warnaStatus[$status] ?? [
                    'background' => '#e5e7eb',
                    'color' => '#374151',
                ];
            @endphp

            <div style="margin: 15px 0;">
                <strong>Status Tagihan:</strong>

            @if ($status == 'Lunas')
                <span style="background: #dcfce7; color: #166534; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                    Lunas
                </span>
            @elseif ($status == 'Belum Lunas')
                <span style="background: #fef3c7; color: #92400e; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                    Belum Lunas
                </span>
            @elseif ($status == 'Terlambat')
                <span style="background: #fee2e2; color: #991b1b; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                    Terlambat
                </span>
            @else
                <span style="background: #e5e7eb; color: #374151; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                    {{ $status }}
                </span>
            @endif
            </div>

            <a href="{{ route('penghuni.tagihan.index') }}"
               class="btn btn-primary">
                Lihat Tagihan Saya
            </a>

        @else

            <p class="text-muted">
                Belum ada tagihan untuk bulan ini.
            </p>

            <a href="{{ route('penghuni.tagihan.index') }}"
               class="btn btn-primary">
                Lihat Tagihan Saya
            </a>

        @endif

    </div>

    {{-- Informasi Pembayaran --}}
    <div class="card" style="margin-top: 25px;">

        <h2>Informasi Pembayaran</h2>

        <p class="text-muted">
            Pembayaran dilakukan melalui transfer bank.
            Setelah melakukan pembayaran, penghuni dapat
            mengunggah bukti pembayaran pada halaman detail
            tagihan untuk diverifikasi oleh Pemilik Kos.
        </p>

    </div>

@endsection
