@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')

    <div class="card form-card">

        <div class="form-header">

            <h1>Ubah Password</h1>

            <p class="text-muted">
                Ubah password akun dengan memasukkan password lama
                dan password baru.
            </p>

        </div>

        <form
            action="{{ route('penghuni.password.update') }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="password_lama">
                    Password Lama
                </label>

                <input
                    type="password"
                    id="password_lama"
                    name="password_lama"
                    required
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
                    minlength="8"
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
                    minlength="8"
                    placeholder="Ulangi password baru"
                    required
                >

            </div>

            <div class="form-actions">

                <button type="submit">
                    Simpan Password
                </button>

                <a
                    href="{{ route('penghuni.dashboard') }}"
                    class="btn btn-secondary"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

@endsection