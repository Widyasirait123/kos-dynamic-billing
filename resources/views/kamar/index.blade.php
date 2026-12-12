@extends('layouts.app')

@section('title', 'Data Kamar')

@section('content')

    <div class="card">
        <h1>Data Kamar</h1>

        <p class="text-muted">
            Kelola data kamar, harga sewa, dan status kamar kos.
        </p>

        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="actions">
            <a href="{{ route('kamar.create') }}" class="btn">
                + Tambah Kamar
            </a>

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                Kembali ke Dashboard
            </a>
        </div>
    </div>


    <div class="card">

        @if ($kamar->isEmpty())

            <p class="text-muted">
                Belum ada data kamar.
            </p>

        @else

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Kamar</th>
                            <th>Tipe Kamar</th>
                            <th>Harga Sewa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($kamar as $item)

                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->nomor_kamar }}
                                </td>

                                <td>
                                    {{ $item->tipe_kamar ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($item->status_kamar == 'Tersedia')

                                        <span class="badge badge-success">
                                            Tersedia
                                        </span>

                                    @else

                                        <span class="badge badge-primary">
                                            Terisi
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    <div class="actions">

                                        <a
                                            href="{{ route('kamar.edit', $item->id_kamar) }}"
                                            class="btn"
                                        >
                                            Ubah
                                        </a>

                                        <form
                                            action="{{ route('kamar.destroy', $item->id_kamar) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data kamar ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-danger">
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