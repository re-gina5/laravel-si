@extends('dosen.layout')

@section('title', 'Tambah Dosen')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="h4 mb-0">Tambah Dosen</h1>
        </div>

        <div class="card-body">
            <form action="{{ route('dosen.store') }}" method="POST">
                @csrf

                @include('dosen.form')
            </form>
        </div>
    </div>
@endsection