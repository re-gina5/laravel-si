@extends('external-posts.layout')

@section('isi', 'Detail Artikel')

@section('content')
    <a href="{{ route('referensi-posts.index') }}" class="btn btn-link ps-0">
        Kembali ke daftar
    </a>

    @if ($error)
        <div class="alert alert-warning" role="alert">{{ $error }}</div>
    @elseif ($post)
        <article class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3">{{ $post['title'] }}</h1>
                <p class="text-secondary">Penulis #{{ $post['userId'] ?? '-' }}</p>
                <p class="mb-0">{{ $post['body'] }}</p>
            </div>
        </article>
    @endif
@endsection