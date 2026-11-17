<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Berkas Mahasiswa | Laravel SI</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --navy: #142d48;
            --teal: #0fa69c;
            --background: #edf3f9;
            --text: #18314d;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 230px;
            padding: 28px 18px;
            background: var(--navy);
            color: white;
            display: flex;
            flex-direction: column;
        }

        .brand {
            padding: 0 12px;
            margin-bottom: 38px;
            font-size: 23px;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }

        .sidebar-menu {
            display: grid;
            gap: 8px;
        }

        .sidebar-menu a {
            display: block;
            padding: 13px 15px;
            border-radius: 9px;
            color: #d7e5f3;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar-menu a:hover {
            background: #25425e;
            color: white;
        }

        .sidebar-menu a.active {
            background: var(--teal);
            color: white;
            font-weight: 600;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 24px 12px 0;
            font-size: 13px;
            color: #bed0e1;
        }

        .account-name {
            margin: 5px 0 14px;
            color: white;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .main-content {
            margin-left: 230px;
            padding: 38px;
            max-width: 1700px;
        }

        .eyebrow {
            margin-bottom: 8px;
            color: #078d85;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.8px;
        }

        .page-title {
            margin-bottom: 8px;
            font-size: clamp(23px, 3vw, 31px);
            font-weight: 700;
        }

        .page-description {
            color: #718198;
            font-size: 14px;
        }

        .nim-badge {
            padding: 9px 14px;
            background: white;
            border: 1px solid #dce5ee;
            border-radius: 9px;
            font-size: 12px;
            white-space: nowrap;
        }

        .access-banner {
            margin-top: 24px;
            padding: 15px 18px;
            border: 1px solid #bce7df;
            border-radius: 10px;
            background: #e5f7f2;
            color: #087c70;
            font-size: 14px;
        }

        .card {
            border: 1px solid #e2e9f1;
            border-radius: 14px;
            overflow: hidden;
        }

        .shadow-sm {
            box-shadow: 0 5px 18px rgba(23, 49, 77, 0.04) !important;
        }

        .card-header {
            padding: 20px 22px 10px;
            background: white;
            border: 0;
            color: var(--text);
            font-size: 16px;
            font-weight: 700;
        }

        .card-body {
            padding: 20px 22px;
        }

        .btn-primary {
            background: var(--teal);
            border-color: var(--teal);
        }

        .btn-primary:hover {
            background: #07877f;
            border-color: #07877f;
        }

        .btn-outline-primary {
            background: #e8f7f5;
            border-color: #d1eeea;
            color: #087e77;
        }

        .btn-outline-primary:hover {
            background: var(--teal);
            border-color: var(--teal);
            color: white;
        }

        .btn,
        .form-control,
        .form-select {
            border-radius: 8px;
        }

        .form-label {
            font-size: 13px;
            color: #54677d;
        }

        .form-control,
        .form-select {
            border-color: #dce5ee;
        }

        .card img {
            display: block;
            margin-left: auto;
            margin-right: auto;
            object-fit: contain;
        }

        .card strong {
            overflow-wrap: anywhere;
        }

        .details-panel {
            margin-top: 28px;
            padding: 20px 22px;
            border: 1px solid #e2e9f1;
            border-radius: 14px;
            background: white;
        }

        .details-panel summary {
            cursor: pointer;
            font-weight: 600;
        }

        .details-panel dt {
            color: #6c7b8f;
            font-weight: 500;
        }

        .details-panel dd {
            overflow-wrap: anywhere;
        }

        .table th {
            background: #f3f7fb;
            color: #54677d;
            font-size: 13px;
        }

        .table td {
            font-size: 14px;
        }

        @media (max-width: 991px) {
            .sidebar {
                width: 190px;
            }

            .main-content {
                margin-left: 190px;
                padding: 26px 20px;
            }

            .main-content > section > .col-md-5,
            .main-content > section > .col-md-7 {
                width: 100%;
            }
        }

        @media (max-width: 640px) {
            .sidebar {
                position: static;
                width: 100%;
                padding: 18px;
            }

            .brand {
                margin-bottom: 16px;
            }

            .sidebar-menu {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sidebar-footer {
                padding-top: 18px;
            }

            .main-content {
                margin-left: 0;
                padding: 24px 16px;
            }

            .card-body .d-flex {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <a class="brand" href="{{ route('home') }}">
            ◈ laravel-si
        </a>

        <nav class="sidebar-menu" aria-label="Menu utama">
            @can('view-admin-panel')
                <a href="{{ route('admin.dashboard') }}">
                    Dashboard Admin
                </a>
            @endcan

            <a
                href="{{ route('mahasiswa.index') }}"
                class="active"
                aria-current="page"
            >
                Mahasiswa
            </a>

            <a href="{{ route('dosen.index') }}">
                Dosen
            </a>

            <a href="{{ route('home') }}">
                Beranda
            </a>
        </nav>

        <div class="sidebar-footer">
            Masuk sebagai {{ ucfirst(auth()->user()->role) }}

            <div class="account-name">
                {{ auth()->user()->name }}
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="btn btn-outline-light btn-sm w-100"
                >
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div>
                <div class="eyebrow">
                    LARAVEL-SI · PRAKTIKUM 10
                </div>

                <h1 class="page-title">
                    Berkas Mahasiswa · akses {{ auth()->user()->role }}
                </h1>

                <p class="page-description mb-0">
                    Kelola foto profil dan dokumen pendukung
                    {{ $mahasiswa->nama }}.
                </p>
            </div>

            <span class="nim-badge">
                NIM {{ $mahasiswa->nim }}
            </span>
        </header>

        @can('update', $mahasiswa)
            <div class="access-banner">
                Mode admin: Anda dapat mengunggah, mengganti foto,
                mengunduh, dan menghapus berkas mahasiswa.
            </div>
        @else
            <div class="access-banner">
                Mode lihat saja: staff boleh melihat dan mengunduh,
                tetapi tidak boleh mengunggah atau menghapus.
            </div>
        @endcan

        @if (session('success'))
            <div class="alert alert-success mt-3" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mt-3" role="alert">
                <strong>Unggahan belum berhasil.</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form foto dan dokumen yang sudah dibuat sebelumnya --}}
        @include('mahasiswa.partials.files')

        <details class="details-panel">
            <summary>Identitas mahasiswa</summary>

            <dl class="row mt-4 mb-0">
                <dt class="col-sm-3">NIM</dt>
                <dd class="col-sm-9">{{ $mahasiswa->nim }}</dd>

                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $mahasiswa->nama }}</dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">
                    {{ $mahasiswa->email ?? '-' }}
                </dd>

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

                <dt class="col-sm-3">Program Studi</dt>
                <dd class="col-sm-9">
                    {{ $mahasiswa->programStudi?->nama ?? '-' }}
                </dd>

                <dt class="col-sm-3">Jenjang</dt>
                <dd class="col-sm-9">
                    {{ $mahasiswa->programStudi?->jenjang ?? '-' }}
                </dd>
            </dl>
        </details>

        <details class="details-panel">
            <summary>
                Mata kuliah yang diambil
                ({{ $mahasiswa->mataKuliahs->count() }})
            </summary>

            <div class="table-responsive mt-4">
                <table class="table table-bordered align-middle mb-0">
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
        </details>

        <a
            href="{{ route('mahasiswa.index') }}"
            class="btn btn-outline-secondary mt-4"
        >
            ← Kembali ke Daftar
        </a>
    </main>
</body>
</html>