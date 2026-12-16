@extends('layouts.app')

@section('title', 'Sistem Informasi Rumah Kos')

@section('content')

<style>
    .welcome-page {
        width: 100%;
        max-width: 1050px;
        margin: 25px auto;
        padding: 15px;
        box-sizing: border-box;
    }

    /* BAGIAN UTAMA */
    .welcome-hero {
        background: linear-gradient(135deg, #eff6ff, #ffffff);
        border: 1px solid #dbeafe;
        border-radius: 16px;
        padding: 45px 30px;
        text-align: center;
        box-shadow: 0 5px 18px rgba(15, 23, 42, 0.05);
    }

    .welcome-hero h1 {
        color: #172554;
        font-size: 29px;
        line-height: 1.4;
        margin: 0 0 14px;
    }

    .welcome-hero p {
        color: #64748b;
        max-width: 650px;
        margin: 0 auto;
        line-height: 1.8;
        font-size: 15px;
    }

    /* TOMBOL */
    .welcome-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 26px;
    }

    .welcome-actions a {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 155px;
        min-height: 43px;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        box-sizing: border-box;
    }

    .welcome-login {
        background: #2563eb;
        color: white;
    }

    .welcome-login:hover {
        background: #1d4ed8;
        color: white;
    }

    .welcome-register {
        background: white;
        color: #334155;
        border: 1px solid #cbd5e1;
    }

    .welcome-register:hover {
        background: #f8fafc;
        color: #334155;
    }

    /* JUDUL FITUR */
    .welcome-section-title {
        text-align: center;
        color: #172554;
        font-size: 21px;
        margin: 32px 0 20px;
    }

    /* GRID FITUR */
    .welcome-features {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 18px;
        margin-top: 20px;
    }

    .welcome-feature {
        grid-column: span 2;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 25px 20px;
        min-height: 195px;
        box-sizing: border-box;
        text-align: center;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .welcome-feature:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }

    /* POSISI KOTAK BARIS KEDUA */
    .welcome-feature:nth-child(4) {
        grid-column: 2 / span 2;
    }

    .welcome-feature:nth-child(5) {
        grid-column: 4 / span 2;
    }

    /* IKON */
    .welcome-feature .welcome-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        border-radius: 14px;
        font-size: 36px;
        margin: 0 auto 16px;
        float: none;
    }

    /* JUDUL FITUR */
    .welcome-feature h3 {
        color: #1e293b;
        font-size: 16px;
        margin: 0 0 10px;
        text-align: center;
    }

    /* KETERANGAN FITUR */
    .welcome-feature p {
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
        text-align: center;
    }

    /* FOOTER */
    .welcome-footer {
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 28px;
    }

    /* TAMPILAN TABLET DAN HP */
    @media (max-width: 700px) {
        .welcome-page {
            margin: 12px auto;
            padding: 10px;
        }

        .welcome-hero {
            padding: 32px 18px;
        }

        .welcome-hero h1 {
            font-size: 23px;
        }

        .welcome-section-title {
            font-size: 19px;
        }

        .welcome-features {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .welcome-feature,
        .welcome-feature:nth-child(4),
        .welcome-feature:nth-child(5) {
            grid-column: auto;
            min-height: 190px;
            padding: 20px 12px;
        }

        .welcome-feature:last-child {
            grid-column: 1 / -1;
            width: calc(50% - 6px);
            justify-self: center;
        }
    }

    @media (max-width: 430px) {
        .welcome-features {
            grid-template-columns: 1fr;
        }

        .welcome-feature,
        .welcome-feature:nth-child(4),
        .welcome-feature:nth-child(5),
        .welcome-feature:last-child {
            grid-column: 1;
            width: 100%;
        }
    }
</style>

<div class="welcome-page">

    <!-- BAGIAN PENGENALAN -->
    <div class="welcome-hero">

        <h1>
            Sistem Informasi Pengelolaan Rumah Kos
        </h1>

        <p>
            Sistem informasi untuk membantu Pemilik Kos dalam
            mengelola data kamar, penghuni, komponen biaya,
            tagihan, dan pembayaran dengan metode Dynamic Billing.
        </p>

        <div class="welcome-actions">

            <a href="{{ route('login') }}" class="welcome-login">
                Login
            </a>

            <a href="{{ route('register') }}" class="welcome-register">
                Registrasi Pemilik Kos
            </a>

        </div>

    </div>

    <!-- BAGIAN FITUR -->
    <h2 class="welcome-section-title">
        Fitur Utama Sistem
    </h2>

    <div class="welcome-features">

        <!-- FITUR 1 -->
        <div class="welcome-feature">

            <div class="welcome-icon">🏠</div>

            <h3>Pengelolaan Kamar</h3>

            <p>
                Mengelola data kamar, harga sewa,
                dan status ketersediaan kamar kos.
            </p>

        </div>

        <!-- FITUR 2 -->
        <div class="welcome-feature">

            <div class="welcome-icon">👥</div>

            <h3>Pengelolaan Penghuni</h3>

            <p>
                Mengelola data penghuni, informasi,
                dan akun pengguna rumah kos.
            </p>

        </div>

        <!-- FITUR 3 -->
        <div class="welcome-feature">

            <div class="welcome-icon">🧾</div>

            <h3>Komponen Biaya</h3>

            <p>
                Mengelola berbagai komponen biaya
                tetap, variabel, dan kondisional.
            </p>

        </div>

        <!-- FITUR 4 -->
        <div class="welcome-feature">

            <div class="welcome-icon">📄</div>

            <h3>Pengelolaan Tagihan</h3>

            <p>
                Membuat tagihan berdasarkan komponen biaya
                dengan metode Dynamic Billing.
            </p>

        </div>

        <!-- FITUR 5 -->
        <div class="welcome-feature">

            <div class="welcome-icon">💳</div>

            <h3>Pembayaran</h3>

            <p>
                Memudahkan penghuni mengirim bukti pembayaran
                dan Pemilik Kos melakukan verifikasi.
            </p>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="welcome-footer">

        Sistem Informasi Pengelolaan Tagihan dan Pembayaran Rumah Kos

        <br>

        Metode Dynamic Billing

    </div>

</div>

@endsection
