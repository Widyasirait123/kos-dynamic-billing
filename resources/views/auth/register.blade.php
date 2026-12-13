@extends('layouts.app')

@section('title', 'Registrasi Pemilik Kos')

@section('content')

<style>

    .register-page {
        position: relative;
        min-height: calc(100vh - 130px);
        overflow: hidden;

        background:
            radial-gradient(
                circle at 10% 20%,
                #dbeafe 0,
                transparent 28%
            ),
            radial-gradient(
                circle at 90% 80%,
                #e0e7ff 0,
                transparent 25%
            ),
            #ffffff;

        border-radius: 24px;
    }

    .register-container {
        position: relative;
        z-index: 2;

        width: 100%;
        max-width: 1150px;

        margin: auto;
        padding: 45px 40px;

        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        align-items: center;
        gap: 75px;

        box-sizing: border-box;
    }


    /* ==============================
       BAGIAN KIRI
    ============================== */

    .register-visual {
        position: relative;
        padding: 20px;
    }

    .register-brand {
        display: flex;
        align-items: center;
        gap: 12px;

        margin-bottom: 45px;

        color: #1e3a8a;
        font-weight: 800;
        font-size: 18px;
    }

    .register-logo {
        width: 46px;
        height: 46px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 14px;

        background:
            linear-gradient(
                135deg,
                #2563eb,
                #4f46e5
            );

        box-shadow:
            0 10px 25px rgba(37, 99, 235, 0.25);
    }

    .register-logo svg {
        width: 27px;
        height: 27px;
        stroke: white;
    }

    .register-title {
        margin: 0 0 15px;

        color: #0f172a;

        font-size: 38px;
        line-height: 1.2;

        font-weight: 800;
    }

    .register-title span {
        color: #2563eb;
    }

    .register-description {
        max-width: 470px;

        margin: 0;

        color: #64748b;

        font-size: 15px;
        line-height: 1.8;
    }


    /* ==============================
       //ILUSTRASI//
    ============================== */

    .register-illustration {
        position: relative;

        height: 270px;

        margin-top: 35px;

        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .illustration-circle {
        position: absolute;

        width: 255px;
        height: 255px;

        top: 0;

        border-radius: 50%;

        background:
            linear-gradient(
                135deg,
                #dbeafe,
                #eef2ff
            );
    }

    .building {
        position: relative;
        z-index: 3;

        width: 285px;
        height: 175px;

        background: #ffffff;

        border: 2px solid #bfdbfe;

        border-radius: 14px 14px 5px 5px;

        box-shadow:
            0 20px 40px rgba(15, 23, 42, 0.15);
    }

    .building-roof {
        position: absolute;

        width: 315px;
        height: 24px;

        left: -17px;
        top: -20px;

        background:
            linear-gradient(
                90deg,
                #2563eb,
                #4f46e5
            );

        border-radius: 10px 10px 4px 4px;
    }

    .building-sign {
        position: absolute;

        top: 17px;
        left: 50%;

        transform: translateX(-50%);

        padding: 5px 15px;

        border-radius: 20px;

        background: #eff6ff;

        color: #2563eb;

        font-size: 11px;
        font-weight: 800;

        white-space: nowrap;
    }

    .rooms {
        position: absolute;

        left: 25px;
        right: 25px;
        bottom: 20px;

        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .room {
        position: relative;

        height: 80px;

        border: 2px solid #bfdbfe;

        border-radius: 7px 7px 2px 2px;

        background: #eff6ff;
    }

    .room::before {
        content: "";

        position: absolute;

        width: 25px;
        height: 32px;

        bottom: 0;
        left: 50%;

        transform: translateX(-50%);

        border-radius: 4px 4px 0 0;

        background: #2563eb;
    }

    .room::after {
        content: "";

        position: absolute;

        width: 7px;
        height: 7px;

        bottom: 13px;
        left: calc(50% + 6px);

        border-radius: 50%;

        background: white;
    }

    .plant {
        position: absolute;
        z-index: 4;

        bottom: 0;

        width: 35px;
        height: 55px;
    }

    .plant-left {
        left: 20px;
    }

    .plant-right {
        right: 20px;
    }

    .plant::before {
        content: "";

        position: absolute;

        width: 30px;
        height: 30px;

        top: 0;
        left: 2px;

        background: #22c55e;

        border-radius:
            70% 30% 65% 35%;
    }

    .plant::after {
        content: "";

        position: absolute;

        width: 24px;
        height: 25px;

        bottom: 0;
        left: 5px;

        background: #f59e0b;

        border-radius: 5px 5px 8px 8px;
    }


    /* ==============================
       KEUNGGULAN SISTEM
    ============================== */

    .feature-list {
        margin-top: 28px;

        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .feature-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 8px 12px;

        border-radius: 20px;

        background: #ffffff;

        border: 1px solid #dbeafe;

        color: #475569;

        font-size: 12px;
        font-weight: 600;

        box-shadow:
            0 5px 15px rgba(15, 23, 42, 0.04);
    }

    .feature-check {
        width: 18px;
        height: 18px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: #dcfce7;

        color: #16a34a;

        font-size: 11px;
        font-weight: 800;
    }


    /* ==============================
       BAGIAN FORM
    ============================== */

    .register-form-area {
        width: 100%;
        max-width: 480px;

        margin: auto;

        padding: 35px;

        box-sizing: border-box;

        background: rgba(255, 255, 255, 0.92);

        border: 1px solid #e2e8f0;

        border-radius: 22px;

        box-shadow:
            0 20px 50px rgba(15, 23, 42, 0.08);
    }

    .form-badge {
        display: inline-block;

        margin-bottom: 13px;

        padding: 7px 14px;

        border-radius: 30px;

        background: #eff6ff;

        color: #2563eb;

        font-size: 11px;
        font-weight: 800;

        letter-spacing: 0.5px;
    }

    .register-form-area h1 {
        margin: 0 0 8px;

        color: #0f172a;

        font-size: 28px;
    }

    .form-description {
        margin: 0 0 25px;

        color: #64748b;

        font-size: 13px;
        line-height: 1.7;
    }

    .register-form-group {
        margin-bottom: 16px;
    }

    .register-form-group label {
        display: block;

        margin-bottom: 7px;

        color: #334155;

        font-size: 13px;
        font-weight: 700;
    }

    .register-form-group input {
        width: 100%;

        box-sizing: border-box;

        padding: 11px 14px;

        border-radius: 9px;

        background: #ffffff;
    }

    .register-button {
        width: 100%;

        margin-top: 5px;

        padding: 12px 18px;

        border-radius: 9px;

        font-weight: 700;
    }

    .login-section {
        margin-top: 22px;

        padding-top: 18px;

        border-top: 1px solid #e2e8f0;

        text-align: center;

        color: #64748b;

        font-size: 13px;
    }

    .login-section a {
        color: #2563eb;

        font-weight: 700;

        text-decoration: none;
    }

    .login-section a:hover {
        text-decoration: underline;
    }


    /* ==============================
       DEKORASI
    ============================== */

    .register-decoration {
        position: absolute;

        border-radius: 50%;

        pointer-events: none;
    }

    .decoration-one {
        width: 180px;
        height: 180px;

        top: -80px;
        right: 32%;

        background: rgba(37, 99, 235, 0.05);
    }

    .decoration-two {
        width: 230px;
        height: 230px;

        bottom: -130px;
        left: -80px;

        background: rgba(79, 70, 229, 0.06);
    }


    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 950px) {

        .register-container {
            max-width: 650px;

            grid-template-columns: 1fr;

            gap: 30px;

            padding: 40px 30px;
        }

        .register-visual {
            text-align: center;
        }

        .register-brand {
            justify-content: center;

            margin-bottom: 35px;
        }

        .register-description {
            margin: auto;
        }

        .feature-list {
            justify-content: center;
        }

        .register-title {
            font-size: 34px;
        }

    }


    @media (max-width: 600px) {

        .register-page {
            border-radius: 16px;
        }

        .register-container {
            padding: 30px 15px;
        }

        .register-brand {
            font-size: 15px;
        }

        .register-title {
            font-size: 28px;
        }

        .register-illustration {
            transform: scale(0.85);

            margin-left: -25px;
            margin-right: -25px;
        }

        .register-form-area {
            padding: 27px 20px;

            border-radius: 18px;
        }

        .register-form-area h1 {
            font-size: 25px;
        }

    }

</style>


<div class="register-page">

    <div
        class="register-decoration decoration-one"
    ></div>

    <div
        class="register-decoration decoration-two"
    ></div>


    <div class="register-container">


        {{-- =========================
             BAGIAN KIRI
        ========================== --}}

        <div class="register-visual">


            <div class="register-brand">

                <div class="register-logo">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M3 11.5L12 4l9 7.5"></path>

                        <path d="M5 10v10h14V10"></path>

                        <path d="M9 20v-6h6v6"></path>
                    </svg>

                </div>

                Sistem Informasi Rumah Kos

            </div>


            <h2 class="register-title">

                Mulai Kelola Rumah Kos

                <span>
                    Lebih Praktis.
                </span>

            </h2>


            <p class="register-description">
                Buat akun Pemilik Kos untuk mengelola
                data penghuni, kamar, tagihan, pembayaran,
                dan laporan dalam satu sistem.
            </p>


            <div class="register-illustration">

                <div class="illustration-circle"></div>


                <div class="building">

                    <div class="building-roof"></div>

                    <div class="building-sign">
                        RUMAH KOS
                    </div>


                    <div class="rooms">

                        <div class="room"></div>

                        <div class="room"></div>

                        <div class="room"></div>

                    </div>

                </div>


                <div class="plant plant-left"></div>

                <div class="plant plant-right"></div>

            </div>


            <div class="feature-list">

                <div class="feature-item">

                    <span class="feature-check">
                        ✓
                    </span>

                    Data Penghuni

                </div>


                <div class="feature-item">

                    <span class="feature-check">
                        ✓
                    </span>

                    Dynamic Billing

                </div>


                <div class="feature-item">

                    <span class="feature-check">
                        ✓
                    </span>

                    Pembayaran

                </div>

            </div>


        </div>



        {{-- =========================
             BAGIAN KANAN
        ========================== --}}

        <div class="register-form-area">


            <span class="form-badge">
                DAFTAR PEMILIK KOS
            </span>


            <h1>
                Buat Akun
            </h1>


            <p class="form-description">
                Lengkapi data berikut untuk membuat
                akun Pemilik Kos.
            </p>


            <form
                action="{{ route('register.store') }}"
                method="POST"
            >

                @csrf


                <div class="register-form-group">

                    <label for="nama">
                        Nama
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama"
                        required
                        autofocus
                    >

                </div>

                <div class="register-form-group">

                    <label for="nama_kos">
                        Nama Kos
                    </label>

                    <input
                        type="text"
                        id="nama_kos"
                        name="nama_kos"
                        value="{{ old('nama_kos') }}"
                        placeholder="Masukkan nama kos"
                        required
                    >

                </div>


                <div class="register-form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                    >

                </div>


                <div class="register-form-group">

                    <label for="no_hp">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        placeholder="Masukkan nomor HP"
                        required
                    >

                </div>


                <div class="register-form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                </div>


                <div class="register-form-group">

                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan kembali password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="register-button"
                >
                    Daftar
                </button>

            </form>


            <div class="login-section">

                Sudah memiliki akun?

                <a href="{{ route('login') }}">
                    Login
                </a>

            </div>


        </div>

    </div>

</div>

@endsection