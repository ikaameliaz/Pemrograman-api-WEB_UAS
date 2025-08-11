@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Anggota</h2>
    
    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nama">Nama Anggota</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" name="email" id="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="telepon">telepon</label>
            <input type="text" name="telepon" id="telepon" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary mt-3">Batal</a>
    </form>
</div>
@endsection
