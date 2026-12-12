@extends('layouts.app')

@section('title', 'Sistem Informasi Rumah Kos')

@section('content')

    <div
        class="card"
        style="
            max-width: 750px;
            margin: 60px auto;
            text-align: center;
        "
    >

        <h1>Sistem Informasi Pengelolaan Rumah Kos</h1>

        <p class="text-muted">
            Sistem informasi pengelolaan tagihan dan pembayaran
            rumah kos dengan metode Dynamic Billing.
        </p>

        <div
            class="actions"
            style="
                justify-content: center;
                margin-top: 25px;
            "
        >

            <a
                href="{{ route('login') }}"
                class="btn"
            >
                Login
            </a>

            <a
                href="{{ route('register') }}"
                class="btn btn-secondary"
            >
                Registrasi Pemilik Kos
            </a>

        </div>

    </div>

@endsection