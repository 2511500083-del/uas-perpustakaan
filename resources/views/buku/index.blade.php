@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Buku</h3>

    <a href="{{ route('buku.create') }}" class="btn btn-primary">
        + Tambah Buku
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}

        <button type="button" class="btn-close"
            data-bs-dismiss="alert" aria-label="Close">
        </button>
    </div>
@endif


<form action="{{ route('buku.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control"
            placeholder="Cari kode buku atau judul..."
            value="{{ request('search') }}">

        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>


<div class="card">
    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tahun Terbit</th>
                    <th>Stok</th>
                    <th>Rak</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bukus as $buku)
                    <tr>
                        <td>{{ $loop->iteration + ($bukus->currentPage() - 1) * $bukus->perPage() }}</td>
                        <td>{{ $buku->kode_buku }}</td>
                        <td>{{ $buku->judul }}</td>
                        <td>{{ $buku->kategori->nama_kategori }}</td>
                        <td>{{ $buku->tahun_terbit }}</td>
                        <td>{{ $buku->stok }}</td>
                        <td>{{ $buku->rak ?? '-' }}</td>

                        <td>
                            <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Data buku belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $bukus->links() }}

    </div>
</div>

@endsection
