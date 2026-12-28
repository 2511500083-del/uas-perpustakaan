@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')

<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">Detail Buku</h5>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="30%">Kode Buku</th>
                <td>{{ $buku->kode_buku }}</td>
            </tr>

            <tr>
                <th>Judul Buku</th>
                <td>{{ $buku->judul }}</td>
            </tr>

            <tr>
                <th>Kategori</th>
                <td>{{ $buku->kategori->nama_kategori }}</td>
            </tr>

            <tr>
                <th>Tahun Terbit</th>
                <td>{{ $buku->tahun_terbit }}</td>
            </tr>

            <tr>
                <th>Stok</th>
                <td>{{ $buku->stok }}</td>
            </tr>

            <tr>
                <th>Rak</th>
                <td>{{ $buku->rak ?? '-' }}</td>
            </tr>
        </table>

        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">
            Edit Buku
        </a>

    </div>
</div>

@endsection
