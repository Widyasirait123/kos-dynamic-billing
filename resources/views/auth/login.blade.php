
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<style>
    .auth-page {
        position: relative;
        min-height: calc(100vh - 130px);
        overflow: hidden;
        background:
            radial-gradient(circle at 10% 20%, #dbeafe 0, transparent 28%),
            radial-gradient(circle at 90% 80%, #e0e7ff 0, transparent 25%),
            #ffffff;
        border-radius: 24px;
    }

    .auth-container {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        align-items: center;
        gap: 70px;
        width: 100%;
        max-width: 1150px;
        min-height: 650px;
        margin: auto;
        padding: 40px;
        box-sizing: border-box;
    }

    /* BAGIAN ILUSTRASI DAN INFORMASI */

    .auth-visual {
        position: relative;
        padding: 20px;
    }

    .auth-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 50px;
        color: #1e3a8a;
        font-size: 18px;
        font-weight: 800;
    }

    .brand-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.25);
    }

    .brand-logo svg {
        width: 27px;
        height: 27px;
        stroke: white;
    }

    .visual-title {
        margin-bottom: 15px;
        color: #0f172a;
        font-size: 40px;
        font-weight: 800;
        line-height: 1.2;
    }

    .visual-title span {
        color: #2563eb;
    }

    .visual-description {
        max-width: 470px;
        margin: 0;
        color: #64748b;
        font-size: 15px;
        line-height: 1.8;
    }

    /* ILUSTRASI RUMAH KOS */

    .kos-illustration {
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        height: 280px;
        margin-top: 35px;
    }

    .illustration-circle {
        position: absolute;
        top: 5px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: linear-gradient(135deg, #dbeafe, #eef2ff);
    }

    .building {
        position: relative;
        z-index: 3;
        width: 290px;
        height: 180px;
        border: 2px solid #bfdbfe;
        border-radius: 14px 14px 5px 5px;
        background: white;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
    }

    .building-roof {
        position: absolute;
        top: -20px;
        left: -17px;
        width: 320px;
        height: 24px;
        border-radius: 10px 10px 4px 4px;
        background: linear-gradient(90deg, #2563eb, #4f46e5);
    }

    .building-sign {
        position: absolute;
        top: 18px;
        left: 50%;
        padding: 5px 16px;
        transform: translateX(-50%);
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .rooms {
        position: absolute;
        right: 25px;
        bottom: 22px;
        left: 25px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .room {
        position: relative;
        height: 82px;
        border: 2px solid #bfdbfe;
        border-radius: 7px 7px 2px 2px;
        background: #eff6ff;
    }

    .room::before {
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 25px;
        height: 33px;
        transform: translateX(-50%);
        border-radius: 4px 4px 0 0;
        background: #2563eb;
        content: "";
    }

    .room::after {
        position: absolute;
        bottom: 14px;
        left: calc(50% + 6px);
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: white;
        content: "";
    }

    .plant {
        position: absolute;
        z-index: 4;
        bottom: 0;
        width: 35px;
        height: 55px;
    }

    .plant-left {
        left: 30px;
    }

    .plant-right {
        right: 30px;
    }

    .plant::before {
        position: absolute;
        top: 0;
        left: 2px;
        width: 30px;
        height: 30px;
        border-radius: 70% 30% 65% 35%;
        background: #22c55e;
        content: "";
    }

    .plant::after {
        position: absolute;
        bottom: 0;
        left: 5px;
        width: 24px;
        height: 25px;
        border-radius: 5px 5px 8px 8px;
        background: #f59e0b;
        content: "";
    }

    /* FORM LOGIN */

    .auth-form-area {
        width: 100%;
        max-width: 430px;
        margin: auto;
    }

    .form-badge {
        display: inline-block;
        margin-bottom: 15px;
        padding: 7px 14px;
        border-radius: 30px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .auth-form-area h1 {
        margin: 0 0 10px;
        color: #0f172a;
        font-size: 34px;
    }

    .form-description {
        margin: 0 0 32px;
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
    }

    .form-group input {
        width: 100%;
        box-sizing: border-box;
        padding: 13px 15px;
        border-radius: 10px;
        background: #ffffff;
    }

    .forgot-password {
        margin-top: -8px;
        margin-bottom: 18px;
        text-align: right;
    }

    .forgot-password a {
        color: #2563eb;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .forgot-password a:hover {
        text-decoration: underline;
    }

    .login-btn {
        width: 100%;
        margin-top: 5px;
        padding: 13px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .register-section {
        margin-top: 27px;
        padding-top: 22px;
        border-top: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 14px;
        text-align: center;
    }

    .register-section a {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
    }

    .register-section a:hover {
        text-decoration: underline;
    }

    /* DEKORASI LATAR BELAKANG */

    .decoration {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .decoration-one {
        top: -70px;
        right: 30%;
        width: 160px;
        height: 160px;
        background: rgba(37, 99, 235, 0.05);
    }

    .decoration-two {
        bottom: -120px;
        left: -70px;
        width: 220px;
        height: 220px;
        background: rgba(79, 70, 229, 0.06);
    }

    /* TAMPILAN TABLET */

    @media (max-width: 900px) {
        .auth-container {
            grid-template-columns: 1fr;
            gap: 20px;
            max-width: 650px;
            padding: 40px 30px;
        }

        .auth-visual {
            text-align: center;
        }

        .auth-brand {
            justify-content: center;
            margin-bottom: 35px;
        }

        .visual-description {
            margin: auto;
        }

        .visual-title {
            font-size: 34px;
        }

        .kos-illustration {
            height: 260px;
        }

        .auth-form-area {
            padding: 35px 0;
        }
    }

    /* TAMPILAN HP */

    @media (max-width: 600px) {
        .auth-page {
            border-radius: 16px;
        }

        .auth-container {
            padding: 30px 18px;
        }

        .auth-brand {
            font-size: 15px;
        }

        .visual-title {
            font-size: 29px;
        }

        .visual-description {
            font-size: 14px;
        }

        .kos-illustration {
            margin-right: -25px;
            margin-left: -25px;
            transform: scale(0.85);
        }

        .auth-form-area h1 {
            font-size: 29px;
        }
    }
</style>

<div class="auth-page">

    <div class="decoration decoration-one"></div>
    <div class="decoration decoration-two"></div>

    <div class="auth-container">

        {{-- BAGIAN ILUSTRASI --}}

        <div class="auth-visual">

            <div class="auth-brand">

                <div class="brand-logo">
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

            <h2 class="visual-title">
                Kelola Tagihan Kos
                <span>Lebih Mudah.</span>
            </h2>

            <p class="visual-description">
                Kelola data penghuni, kamar, tagihan,
                pembayaran, dan laporan rumah kos dalam
                satu sistem dengan metode Dynamic Billing.
            </p>

            <div class="kos-illustration">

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

        </div>

        {{-- BAGIAN FORM LOGIN --}}

        <div class="auth-form-area">

            <span class="form-badge">
                DYNAMIC BILLING
            </span>

            <h1>
                Selamat Datang 👋
            </h1>

            <p class="form-description">
                Silakan masuk menggunakan akun Anda
                untuk mengakses sistem.
            </p>

            <form
                action="{{ route('login.process') }}"
                method="POST"
                autocomplete="off"
                id="formLoginKos"
            >

                @csrf

                {{-- Input tersembunyi untuk mengurangi autofill --}}

                <input
                    type="text"
                    name="username_dummy"
                    autocomplete="username"
                    tabindex="-1"
                    aria-hidden="true"
                    style="position:absolute;left:-9999px;"
                >

                <input
                    type="password"
                    name="password_dummy"
                    autocomplete="new-password"
                    tabindex="-1"
                    aria-hidden="true"
                    style="position:absolute;left:-9999px;"
                >

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        autocomplete="off"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="new-password"
                        required
                    >

                </div>

                <div class="forgot-password">

                    <a href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>

                </div>

                <button type="submit" class="login-btn">
                    Masuk
                </button>

            </form>

            <div class="register-section">

                Belum memiliki akun Pemilik Kos?

                <a href="{{ route('register') }}">
                    Daftar Sekarang
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
