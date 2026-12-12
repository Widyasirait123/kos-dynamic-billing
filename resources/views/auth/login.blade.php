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
        width: 100%;
        max-width: 1150px;
        min-height: 650px;
        margin: auto;
        padding: 40px;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        align-items: center;
        gap: 70px;
        box-sizing: border-box;
    }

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
        font-weight: 800;
        font-size: 18px;
    }

    .brand-logo {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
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
        line-height: 1.2;
        font-weight: 800;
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

    .kos-illustration {
        position: relative;
        height: 280px;
        margin-top: 35px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .illustration-circle {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: linear-gradient(135deg, #dbeafe, #eef2ff);
        top: 5px;
    }

    .building {
        position: relative;
        z-index: 3;
        width: 290px;
        height: 180px;
        background: white;
        border-radius: 14px 14px 5px 5px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
        border: 2px solid #bfdbfe;
    }

    .building-roof {
        position: absolute;
        width: 320px;
        height: 24px;
        left: -17px;
        top: -20px;
        background: linear-gradient(90deg, #2563eb, #4f46e5);
        border-radius: 10px 10px 4px 4px;
    }

    .building-sign {
        position: absolute;
        top: 18px;
        left: 50%;
        transform: translateX(-50%);
        padding: 5px 16px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .rooms {
        position: absolute;
        left: 25px;
        right: 25px;
        bottom: 22px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .room {
        position: relative;
        height: 82px;
        background: #eff6ff;
        border: 2px solid #bfdbfe;
        border-radius: 7px 7px 2px 2px;
    }

    .room::before {
        content: "";
        position: absolute;
        width: 25px;
        height: 33px;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        background: #2563eb;
        border-radius: 4px 4px 0 0;
    }

    .room::after {
        content: "";
        position: absolute;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: white;
        bottom: 14px;
        left: calc(50% + 6px);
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
        content: "";
        position: absolute;
        width: 30px;
        height: 30px;
        top: 0;
        left: 2px;
        background: #22c55e;
        border-radius: 70% 30% 65% 35%;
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
        line-height: 1.7;
        font-size: 14px;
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
        border-radius: 10px;
        font-weight: 700;
    }

    .register-section {
        margin-top: 27px;
        padding-top: 22px;
        border-top: 1px solid #e2e8f0;
        text-align: center;
        color: #64748b;
        font-size: 14px;
    }

    .register-section a {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
    }

    .register-section a:hover {
        text-decoration: underline;
    }

    .decoration {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .decoration-one {
        width: 160px;
        height: 160px;
        top: -70px;
        right: 30%;
        background: rgba(37, 99, 235, 0.05);
    }

    .decoration-two {
        width: 220px;
        height: 220px;
        bottom: -120px;
        left: -70px;
        background: rgba(79, 70, 229, 0.06);
    }

    @media (max-width: 900px) {
        .auth-container {
            max-width: 650px;
            grid-template-columns: 1fr;
            gap: 20px;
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
            transform: scale(0.85);
            margin-left: -25px;
            margin-right: -25px;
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

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <p style="margin: 0;">
                            {{ $error }}
                        </p>
                    @endforeach
                </div>
            @endif

            <form
                action="{{ route('login.process') }}"
                method="POST"
            >

                @csrf

                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        required
                        autofocus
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
                        required
                    >

                </div>

                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                </div>

                <button
                    type="submit"
                    class="login-btn"
                >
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