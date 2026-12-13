@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@section('content')

    <style>
        .menu-penghuni {
            grid-template-columns: repeat(2, 1fr);
        }

        @media (max-width: 600px) {
            .menu-penghuni {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="card">

        <h1>
            Selamat Datang, {{ auth()->user()->nama }}
        </h1>

        <p class="text-muted">
            Lihat informasi tagihan dan pembayaran
            rumah kos melalui menu yang tersedia.
        </p>

    </div>

    <h2>Menu Utama</h2>

    <div class="menu-grid menu-penghuni">

        <a
            href="{{ route('penghuni.tagihan.index') }}"
            class="menu-card"
        >

            <h3>📄 Tagihan Saya</h3>

            <p class="text-muted">
                Lihat tagihan dan rincian biaya
                pada setiap periode.
            </p>

        </a>

        <a
            href="{{ route('penghuni.riwayat') }}"
            class="menu-card"
        >

            <h3>🕘 Riwayat Tagihan dan Pembayaran</h3>

            <p class="text-muted">
                Lihat riwayat tagihan dan pembayaran
                yang telah dilakukan.
            </p>

        </a>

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