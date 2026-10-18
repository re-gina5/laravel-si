@extends('dosen.layout')

@section('title', 'Edit Dosen')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="h4 mb-0">Edit Dosen</h1>
        </div>

        <div class="card-body">
            <form
                action="{{ route('dosen.update', $dosen) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                @include('dosen.form')
            </form>
        </div>
    </div>
@endsection