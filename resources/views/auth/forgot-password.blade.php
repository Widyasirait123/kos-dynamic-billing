@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')

    <div class="card" style="max-width: 500px; margin: 40px auto;">

        <h1>Lupa Password</h1>

        <p class="text-muted">
            Masukkan email yang terdaftar pada sistem.
            Link untuk mengatur ulang password akan dikirim ke email tersebut.
        </p>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">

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
                    placeholder="Masukkan email"
                    required
                    autofocus
                >
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-primary">
                    Kirim Link Reset Password
                </button>

                <a href="{{ route('login') }}" class="btn-secondary">
                    Kembali ke Login
                </a>
            </div>

        </form>

    </div>

@endsection