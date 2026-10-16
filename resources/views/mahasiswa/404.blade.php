@extends('layouts.mahasiswa')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <h1 class="display-1">404</h1>

            <h2 class="h4">Data atau halaman tidak ditemukan</h2>

            <p class="text-muted">
                Data mungkin sudah dihapus atau alamat yang dibuka tidak sesuai.
            </p>

            <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">
                Kembali ke Daftar Mahasiswa
            </a>
        </div>
    </div>
@endsection