
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3">Daftar Mahasiswa</h1>
            <p class="text-muted">
                Data mahasiswa, program studi, dan jumlah mata kuliah.
            </p>
        </div>

        <div class="d-flex gap-2">
            @can('admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">
                    Dashboard Admin
                </a>
            @endcan

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @can('create', App\Models\Mahasiswa::class)
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb-3">
            Tambah Mahasiswa
        </a>
    @endcan

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="GET" action="{{ route('mahasiswa.index') }}" class="row g-2 mb-4">
                <div class="col-md-8">
                    <input type="search"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama atau NIM mahasiswa..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <p class="text-muted">
                Total hasil: {{ $mahasiswas->total() }} mahasiswa
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Program Studi</th>
                            <th>Jumlah Mata Kuliah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($mahasiswas as $mahasiswa)
                            <tr>
                                <td>{{ $mahasiswas->firstItem() + $loop->index }}</td>
                                <td>{{ $mahasiswa->nim }}</td>
                                <td>{{ $mahasiswa->nama }}</td>
                                <td>{{ $mahasiswa->programStudi?->nama ?? '-' }}</td>
                                <td>{{ $mahasiswa->mata_kuliahs_count }}</td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">

                                        <a href="{{ route('mahasiswa.show', $mahasiswa) }}"
                                           class="btn btn-sm btn-info">
                                            Detail
                                        </a>

                                        @can('update', $mahasiswa)
                                            <a href="{{ route('mahasiswa.edit', $mahasiswa) }}"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('delete', $mahasiswa)
                                            <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endcan

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Data mahasiswa tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $mahasiswas->links() }}

        </div>
    </div>
</div>

</body>
</html>
lin