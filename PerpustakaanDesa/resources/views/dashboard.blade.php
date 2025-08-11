@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header text-center bg-primary text-white py-4">
                    <h3 class="fw-bold">📚 Dashboard Perpustakaan Desa</h3>
                </div>
                <div class="card-body text-center">
                    <p class="fs-5">Selamat datang di <strong>Sistem Informasi Perpustakaan Desa</strong>.</p>
                    <p class="text-muted">Kelola data buku, anggota, dan peminjaman dengan mudah melalui sistem ini.</p>
                    
                    <div class="d-grid gap-3 mt-4">
                        <a href="{{ route('buku.index') }}" class="btn btn-success btn-lg d-flex align-items-center justify-content-center gap-2">
                            📖 Kelola Buku
                        </a>
                        <a href="{{ route('anggota.index') }}" class="btn btn-info btn-lg d-flex align-items-center justify-content-center gap-2">
                            🧑‍🤝‍🧑 Kelola Anggota
                        </a>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-warning btn-lg d-flex align-items-center justify-content-center gap-2">
                            🔄 Kelola Peminjaman
                        </a>
                    </div>
                </div>
                <div class="card-footer text-center bg-light py-3 text-muted">
                    <small>&copy; 2025 Perpustakaan Desa - Semua Hak Dilindungi</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

