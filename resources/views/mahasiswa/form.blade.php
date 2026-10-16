@if ($errors->any())
    <div class="alert alert-danger">
        Data belum berhasil disimpan. Periksa isian yang ditandai.
    </div>
@endif

<div class="mb-3">
    <label for="program_studi_id" class="form-label">
        Program Studi
    </label>

    <select
        id="program_studi_id"
        name="program_studi_id"
        class="form-select @error('program_studi_id') is-invalid @enderror"
    >
        <option value="">Pilih program studi</option>

        @foreach ($programStudis as $programStudi)
            <option
                value="{{ $programStudi->id }}"
                @selected(
                    old('program_studi_id', $mahasiswa->program_studi_id)
                    == $programStudi->id
                )
            >
                {{ $programStudi->nama }}
            </option>
        @endforeach
    </select>

    @error('program_studi_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nim" class="form-label">NIM</label>

    <input
        type="text"
        id="nim"
        name="nim"
        value="{{ old('nim', $mahasiswa->nim) }}"
        class="form-control @error('nim') is-invalid @enderror"
    >

    @error('nim')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Nama</label>

    <input
        type="text"
        id="nama"
        name="nama"
        value="{{ old('nama', $mahasiswa->nama) }}"
        class="form-control @error('nama') is-invalid @enderror"
    >

    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>

    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email', $mahasiswa->email) }}"
        class="form-control @error('email') is-invalid @enderror"
    >

    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="no_hp" class="form-label">Nomor HP</label>

    <input
        type="text"
        id="no_hp"
        name="no_hp"
        value="{{ old('no_hp', $mahasiswa->no_hp) }}"
        class="form-control @error('no_hp') is-invalid @enderror"
    >

    @error('no_hp')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="angkatan" class="form-label">Angkatan</label>

    <input
        type="number"
        id="angkatan"
        name="angkatan"
        value="{{ old('angkatan', $mahasiswa->angkatan) }}"
        class="form-control @error('angkatan') is-invalid @enderror"
    >

    @error('angkatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="status" class="form-label">Status</label>

    <select
        id="status"
        name="status"
        class="form-select @error('status') is-invalid @enderror"
    >
        <option value="">Pilih status</option>

        @foreach (['aktif' => 'Aktif', 'cuti' => 'Cuti', 'lulus' => 'Lulus'] as $value => $label)
            <option
                value="{{ $value }}"
                @selected(old('status', $mahasiswa->status ?? 'aktif') === $value)
            >
                {{ $label }}
            </option>
        @endforeach
    </select>

    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        {{ $buttonText }}
    </button>

    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
        Batal
    </a>
</div>