
<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: #f3f6fb;
        color: #1f2937;
        font-family: Arial, sans-serif;
    }

    .navbar {
        background: #172554;
        padding: 17px 7%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar a {
        color: white;
        text-decoration: none;
    }

    .nav-links a {
        margin-left: 22px;
        font-size: 14px;
    }

    .page {
        max-width: 900px;
        margin: 38px auto;
        padding: 0 20px;
    }

    .card {
        padding: 28px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .06);
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: white;
        font-size: 15px;
    }

    .error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 13px;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 26px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .button {
        padding: 11px 18px;
        border: 0;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
    }

    .button-back {
        background: #e5e7eb;
        color: #1f2937;
    }

    .button-save {
        background: #2563eb;
        color: white;
    }

    @media (max-width: 600px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .card {
            padding: 20px;
        }
    }
</style>

<nav class="navbar">
    <a href="{{ route('home') }}">
        <strong>Laravel SIPertemuan 7</strong>
    </a>

    <div class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
    </div>
</nav>

<main class="page">
    <h1>Tambah Mahasiswa</h1>
    <p>Lengkapi informasi mahasiswa pada formulir berikut.</p>

    <section class="card">
        <form action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input
                        id="nim"
                        name="nim"
                        value="{{ old('nim') }}"
                        required
                    >
                    @error('nim')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        required
                    >
                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="program_studi_id">Program Studi</label>
                    <select id="program_studi_id" name="program_studi_id" required>
                        <option value="">-- Pilih Program Studi --</option>

                        @foreach ($programStudis as $programStudi)
                            <option
                                value="{{ $programStudi->id }}"
                                {{ old('program_studi_id') == $programStudi->id ? 'selected' : '' }}
                            >
                                {{ $programStudi->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('program_studi_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="angkatan">Angkatan</label>
                    <input
                        id="angkatan"
                        type="number"
                        name="angkatan"
                        value="{{ old('angkatan') }}"
                        min="2000"
                        max="{{ date('Y') }}"
                        required
                    >
                    @error('angkatan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Mahasiswa</label>
                    <select id="status" name="status" required>
                        <option value="">-- Pilih Status --</option>

                        <option value="aktif"
                            {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="cuti"
                            {{ old('status') === 'cuti' ? 'selected' : '' }}>
                            Cuti
                        </option>

                        <option value="lulus"
                            {{ old('status') === 'lulus' ? 'selected' : '' }}>
                            Lulus
                        </option>
                    </select>

                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="actions">
                <a class="button button-back" href="{{ route('mahasiswa.index') }}">
                    Batal
                </a>

                <button class="button button-save" type="submit">
                    Simpan Mahasiswa
                </button>
            </div>
        </form>
    </section>
</main>
