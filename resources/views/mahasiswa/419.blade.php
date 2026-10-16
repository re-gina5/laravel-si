@extends('layouts.mahasiswa')

@section('title', 'Sesi Kedaluwarsa')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body text-center py-5">
            <h1 class="display-1">419</h1>

            <h2 class="h4">Form tidak dapat diproses</h2>

            <p class="text-muted">
                Sesi mungkin kedaluwarsa. Buka kembali form dan coba lagi.
            </p>

            <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">
                Kembali ke Daftar Mahasiswa
            </a>
        </div>
    </div>
@endsection