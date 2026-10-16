<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Mahasiswa</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="mb-4">
        <h1 class="h3">Detail Mahasiswa</h1>

        <a
            href="{{ route('mahasiswa.index') }}"
            class="btn btn-outline-secondary mt-2"
        >
            Kembali ke Daftar
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            Identitas Mahasiswa
        </div>

        <div class="card-body">
            <dt class="col-sm-3">Nomor HP</dt>
<dd class="col-sm-9">
    {{ $mahasiswa->no_hp ?? '-' }}
</dd>

<dt class="col-sm-3">Angkatan</dt>
<dd class="col-sm-9">
    {{ $mahasiswa->angkatan ?? '-' }}
</dd>

<dt class="col-sm-3">Status</dt>
<dd class="col-sm-9">
    {{ ucfirst($mahasiswa->status ?? '-') }}
</dd>
            <dl class="row mb-0">
                <dt class="col-sm-3">NIM</dt>
                <dd class="col-sm-9">{{ $mahasiswa->nim }}</dd>

                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $mahasiswa->nama }}</dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $mahasiswa->email ?? '-' }}</dd>

                <dt class="col-sm-3">Program Studi</dt>
                <dd class="col-sm-9">
                    {{ $mahasiswa->programStudi?->nama ?? '-' }}
                </dd>

                <dt class="col-sm-3">Jenjang</dt>
                <dd class="col-sm-9">
                    {{ $mahasiswa->programStudi?->jenjang ?? '-' }}
                </dd>
            </dl>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Mata Kuliah yang Diambil
        </div>

        <div class="card-body">
            <p>
                Total mata kuliah:
                <strong>{{ $mahasiswa->mataKuliahs->count() }}</strong>
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Semester</th>
                            <th>Tahun Akademik</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($mahasiswa->mataKuliahs as $mataKuliah)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $mataKuliah->kode }}</td>
                                <td>{{ $mataKuliah->nama }}</td>
                                <td>{{ $mataKuliah->sks }}</td>
                                <td>{{ $mataKuliah->pivot->semester }}</td>
                                <td>
                                    {{ $mataKuliah->pivot->tahun_akademik }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Mahasiswa belum mengambil mata kuliah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>