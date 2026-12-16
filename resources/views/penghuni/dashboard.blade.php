@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@section('content')

    <div class="card">

        <h1>
            Selamat Datang, {{ auth()->user()->nama }}
        </h1>

        <p class="text-muted">
            Lihat informasi tagihan dan pembayaran
            rumah kos melalui halaman dashboard ini.
        </p>

    </div>

    <div class="card" style="margin-top: 25px;">

        <h2>Informasi Tagihan Bulan Ini</h2>

        <p class="text-muted">
            Lihat informasi tagihan rumah kos pada
            periode bulan ini dan periksa rincian
            biaya yang harus dibayarkan.
        </p>

        <a
            href="{{ route('penghuni.tagihan.index') }}"
            class="btn btn-primary"
        >
            Lihat Tagihan Saya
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
