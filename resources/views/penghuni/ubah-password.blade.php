@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')

    <div class="card" style="max-width: 600px;">

        <h1>Ubah Password</h1>

        <p class="text-muted">
            Ubah password akun dengan memasukkan password lama dan password baru.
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

        <form action="{{ route('penghuni.password.update') }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="password_lama">Password Lama</label>
                <input
                    type="password"
                    id="password_lama"
                    name="password_lama"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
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
                    Simpan Password
                </button>

                <a href="{{ route('penghuni.dashboard') }}" 
                   class="btn btn-secondary" 
                   style="display: inline-block; text-decoration: none;">
                    Kembali
                </a>
            </div>

        </form>

    </div>

@endsection