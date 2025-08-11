@extends('layouts.app')

@section('content')
    <h2>Tambah Buku</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="judul">Judul Buku</label>
            <input type="text" id="judul" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="penulis">Penulis</label>
            <input type="text" id="penulis" name="penulis" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="penerbit">Penerbit</label>
            <input type="text" id="penerbit" name="penerbit" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tahun_terbit">Tahun Terbit</label>
            <input type="number" id="tahun_terbit" name="tahun_terbit" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
@endsection

