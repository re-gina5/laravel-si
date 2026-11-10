
<div class="form-grid">

    <div class="form-group">
        <label for="nim">NIM</label>
        <input
            id="nim"
            name="nim"
            value="{{ old('nim', $mahasiswa->nim) }}"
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
            value="{{ old('nama', $mahasiswa->nama) }}"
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
            value="{{ old('email', $mahasiswa->email) }}"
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
                    {{ old('program_studi_id', $mahasiswa->program_studi_id) == $programStudi->id ? 'selected' : '' }}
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
            value="{{ old('angkatan', $mahasiswa->angkatan) }}"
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
            <option value="aktif"
                {{ old('status', $mahasiswa->status) === 'aktif' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="cuti"
                {{ old('status', $mahasiswa->status) === 'cuti' ? 'selected' : '' }}>
                Cuti
            </option>

            <option value="lulus"
                {{ old('status', $mahasiswa->status) === 'lulus' ? 'selected' : '' }}>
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
        {{ $buttonText }}
    </button>
</div>
