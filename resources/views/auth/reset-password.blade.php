@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')

    <div class="card" style="max-width: 500px; margin: 40px auto;">

        <h1>Reset Password</h1>

        <p class="text-muted">
            Masukkan password baru untuk akun Anda.
        </p>

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">

            @csrf

            <input
                type="hidden"
                name="token"
                value="{{ $token }}"
            >

            <div class="form-group">
                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    required
                    readonly
                >
            </div>

            <div class="form-group">
                <label for="password">
                    Password Baru
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password baru"
                    required
                >
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-primary">
                    Simpan Password Baru
                </button>

                <a href="{{ route('login') }}" class="btn-secondary">
                    Kembali ke Login
                </a>
            </div>

        </form>

    </div>

@endsection