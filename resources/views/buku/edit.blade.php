@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<div class="card">
    <div class="card-header bg-warning">
        <h5 class="mb-0">Form Edit Buku</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kategori</label>

                <select name="kategori_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>

                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                @error('kategori_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Buku</label>

                <input
                    type="text"
                    name="kode_buku"
                    class="form-control"
                    value="{{ old('kode_buku', $buku->kode_buku) }}"
                >

                @error('kode_buku')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Buku</label>

                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    value="{{ old('judul', $buku->judul) }}"
                >

                @error('judul')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Terbit</label>

                <input
                    type="number"
                    name="tahun_terbit"
                    class="form-control"
                    value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                >

                @error('tahun_terbit')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>

                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    value="{{ old('stok', $buku->stok) }}"
                >

                @error('stok')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Rak</label>

                <input
                    type="text"
                    name="rak"
                    class="form-control"
                    value="{{ old('rak', $buku->rak) }}"
                >

                @error('rak')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
