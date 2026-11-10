@extends('dosen.layout')

@section('title', 'Daftar Dosen')

@section('content')
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Daftar Dosen</h1>

        @can('create', App\Models\Dosen::class)
            <a href="{{ route('dosen.create') }}"
               class="btn btn-primary">
                Tambah Dosen
            </a>
        @endcan
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>NIDN</th>
                            <th>Nama</th>
                            <th>Program Studi</th>
                            <th>Email</th>
                            <th>Mata Kuliah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dosens as $dosen)
                            <tr>
                                <td>
                                    {{ $dosens->firstItem() + $loop->index }}
                                </td>

                                <td>{{ $dosen->nidn }}</td>
                                <td>{{ $dosen->nama }}</td>

                                <td>
                                    {{ $dosen->programStudi?->nama
                                        ?? $dosen->programStudi?->nama_prodi
                                        ?? $dosen->programStudi?->nama_program_studi
                                        ?? 'Prodi #' . $dosen->program_studi_id }}
                                </td>

                                <td>{{ $dosen->email }}</td>

                                <td>
                                    @forelse ($dosen->mataKuliahs as $mk)
                                        <span class="badge bg-secondary">
                                            {{ $mk->nama
                                                ?? $mk->nama_mk
                                                ?? $mk->nama_mata_kuliah
                                                ?? 'MK #' . $mk->id }}
                                        </span>
                                    @empty
                                        <span class="text-muted">
                                            Belum dipilih
                                        </span>
                                    @endforelse
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a
                                            href="{{ route('dosen.show', $dosen) }}"
                                            class="btn btn-info btn-sm"
                                        >
                                            Detail
                                        </a>

                                        @can('update', $dosen)
                                            <a
                                                href="{{ route('dosen.edit', $dosen) }}"
                                                class="btn btn-warning btn-sm"
                                            >
                                                Edit
                                            </a>
                                        @endcan

                                        @can('delete', $dosen)
                                            <form
                                                action="{{ route('dosen.destroy', $dosen) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus data dosen ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada data dosen.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $dosens->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
