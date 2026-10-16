<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Mahasiswa</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="mb-4">
        <h1 class="h3">Daftar Mahasiswa</h1>
        <p class="text-muted">
            Data mahasiswa, program studi, dan jumlah mata kuliah.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a
    href="{{ route('mahasiswa.create') }}"
    class="btn btn-primary mb-3"
>
    Tambah Mahasiswa
</a>
    <div class="card shadow-sm">
        <div class="card-body">
            <form
                method="GET"
                action="{{ route('mahasiswa.index') }}"
                class="row g-2 mb-4"
            >
                <div class="col-md-8">
                    <label for="search" class="visually-hidden">
                        Cari nama atau NIM
                    </label>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau NIM mahasiswa..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <a
                        href="{{ route('mahasiswa.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Reset
                    </a>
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
                                <td>
                                    {{ $mahasiswas->firstItem() + $loop->index }}
                                </td>

                                <td>{{ $mahasiswa->nim }}</td>

                                <td>{{ $mahasiswa->nama }}</td>

                                <td>
                                    {{ $mahasiswa->programStudi?->nama ?? '-' }}
                                </td>

                                <td>{{ $mahasiswa->mata_kuliahs_count }}</td>

                                <td>
                                    <a
                                        href="{{ route('mahasiswa.show', $mahasiswa) }}"
                                        class="btn btn-sm btn-info"
                                    >
                                        Detail
                                    </a>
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