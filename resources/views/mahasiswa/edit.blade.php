@extends('layouts.mahasiswa')

@section('title', 'Edit Mahasiswa')

@section('content')
    <h1 class="h3 mb-4">Edit Mahasiswa</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form
                method="POST"
                action="{{ route('mahasiswa.update', $mahasiswa) }}"
                novalidate
            >
                @csrf
                @method('PUT')

                @include('mahasiswa.partials.form', [
                    'buttonText' => 'Simpan Perubahan',
                ])
            </form>
        </div>
    </div>
@endsection