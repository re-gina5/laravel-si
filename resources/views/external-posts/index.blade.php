@extends('external-posts.layout')

@section('isi', 'Referensi Artikel Eksternal')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Referensi Artikel Eksternal</h1>
            <p class="text-secondary mb-0">
                Data simulasi JSONPlaceholder. Bukan berita resmi kampus.
            </p>
        </div>

        <a class="btn btn-outline-primary" href="{{ route('referensi-posts.index') }}">
            Muat ulang
        </a>
    </div>

    <form method="GET" action="{{ route('referensi-posts.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <label for="user_id" class="form-label">Pilih penulis (opsional)</label>
            <select id="user_id" name="user_id" class="form-select">
                <option value="">Semua penulis</option>

                @for ($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}" @selected($userId === $i)>Penulis {{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100" type="submit">Tampilkan data</button>
        </div>
    </form>

    @if ($error)
        <div class="alert alert-warning" role="alert">{{ $error }}</div>
    @elseif (count($posts) === 0)
        <div class="alert alert-info" role="status">Belum ada data untuk filter ini.</div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
            @foreach ($posts as $post)
                <div class="col">
                    <article class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <span class="small text-secondary">Penulis #{{ $post['userId'] }}</span>
                            <h2 class="h5 mt-2">{{ $post['title'] }}</h2>
                            <p class="text-secondary">
                                {{ \Illuminate\Support\Str::limit($post['body'], 110) }}
                            </p>

                            <a class="btn btn-sm btn-outline-primary mt-auto"
                               href="{{ route('referensi-posts.show', $post['id']) }}">
                                Baca detail
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection