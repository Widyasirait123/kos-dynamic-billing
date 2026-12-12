@extends('layouts.app')

@section('title', 'Data Penghuni')

@section('content')

    <div class="card">

        <h1>Data Penghuni</h1>

        <p class="text-muted">
            Kelola data penghuni, akun, kamar, dan status tinggal.
        </p>

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="actions">

            <a href="{{ route('penghuni.create') }}" class="btn">
                + Tambah Penghuni
            </a>

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                Kembali ke Dashboard
            </a>

        </div>

    </div>


    <div class="card">

        @if ($penghuni->isEmpty())

            <p class="text-muted">
                Belum ada data penghuni.
            </p>

        @else

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Kamar</th>
                            <th>Status Tinggal</th>
                            <th>Status Akun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($penghuni as $item)

                            @php
                                $hunianAktif = $item->riwayatHunian
                                    ->where('status_hunian', 'Aktif')
                                    ->first();
                            @endphp

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->user->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->user->email ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->user->no_hp ?? '-' }}
                                </td>

                                <td>
                                    {{ $hunianAktif?->kamar?->nomor_kamar ?? '-' }}
                                </td>


                                <td>

                                    @if ($item->status_tinggal == 'Aktif')

                                        <span class="badge badge-success">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="badge badge-danger">
                                            Tidak Aktif
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    @if (($item->user->status_akun ?? '') == 'Aktif')

                                        <span class="badge badge-success">
                                            Aktif
                                        </span>

                                    @elseif (($item->user->status_akun ?? '') == 'Tidak Aktif')

                                        <span class="badge badge-danger">
                                            Tidak Aktif
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            -
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    <a
                                        href="{{ route('penghuni.edit', $item->id_penghuni) }}"
                                        class="btn"
                                    >
                                        Ubah
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

@endsection