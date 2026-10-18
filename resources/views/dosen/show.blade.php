@extends('dosen.layout')

@section('title', 'Detail Dosen')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="h4 mb-0">Detail Dosen</h1>
        </div>

        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">NIDN</dt>
                <dd class="col-sm-9">{{ $dosen->nidn }}</dd>

                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $dosen->nama }}</dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $dosen->email }}</dd>

                <dt class="col-sm-3">Nomor HP</dt>
                <dd class="col-sm-9">{{ $dosen->no_hp ?: '-' }}</dd>

                <dt class="col-sm-3">Program Studi</dt>
                <dd class="col-sm-9">
                    {{ $dosen->programStudi?->nama
                        ?? $dosen->programStudi?->nama_prodi
                        ?? $dosen->programStudi?->nama_program_studi
                        ?? 'Prodi #' . $dosen->program_studi_id }}
                </dd>

                <dt class="col-sm-3">Mata Kuliah</dt>
                <dd class="col-sm-9">
                    <ul class="ps-3">
                        @forelse ($dosen->mataKuliahs as $mk)
                            <li>
                                {{ $mk->nama
                                    ?? $mk->nama_mk
                                    ?? $mk->nama_mata_kuliah
                                    ?? 'MK #' . $mk->id }}
                            </li>
                        @empty
                            <li>Belum ada mata kuliah.</li>
                        @endforelse
                    </ul>
                </dd>
            </dl>

            <a href="{{ route('dosen.edit', $dosen) }}"
               class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('dosen.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
@endsection