@extends('layouts.app')

@section('title', 'Komponen Biaya')

@section('content')

    <div class="card">

        <h1>Komponen Biaya</h1>

        <p class="text-muted">
            Kelola komponen biaya yang digunakan dalam
            perhitungan tagihan penghuni.
        </p>

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="actions">

            <a
                href="{{ route('komponen-biaya.create') }}"
                class="btn"
            >
                + Tambah Komponen Biaya
            </a>

        </div>

    </div>


    <div class="card">

        @if ($komponenBiaya->isEmpty())

            <p class="text-muted">
                Belum ada komponen biaya.
            </p>

        @else

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Komponen</th>
                            <th>Jenis Biaya</th>
                            <th>Nominal Default</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($komponenBiaya as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->nama_komponen }}
                                </td>

                                <td>

                                    @if ($item->jenis_biaya === 'Tetap')

                                        <span class="badge badge-primary">
                                            Tetap
                                        </span>

                                    @elseif ($item->jenis_biaya === 'Berubah')

                                        <span class="badge badge-warning">
                                            Berubah
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            Kondisional
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if ($item->nominal_default !== null)

                                        Rp {{ number_format(
                                            $item->nominal_default,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    @else

                                        -

                                    @endif

                                </td>

                                <td>

                                    @if ($item->status_komponen === 'Aktif')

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

                                    <div class="actions">

                                        <a
                                            href="{{ route(
                                                'komponen-biaya.edit',
                                                $item->id_komponen
                                            ) }}"
                                            class="btn"
                                        >
                                            Ubah
                                        </a>

                                        <form
                                            action="{{ route(
                                                'komponen-biaya.destroy',
                                                $item->id_komponen
                                            ) }}"
                                            method="POST"
                                            onsubmit="return confirm(
                                                'Yakin ingin menghapus komponen biaya ini?'
                                            )"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-danger"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

@endsection