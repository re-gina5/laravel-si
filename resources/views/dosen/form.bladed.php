<div class="row">
    <div class="col-md-6 mb-3">
        <label for="nidn" class="form-label">NIDN</label>

        <input
            type="text"
            name="nidn"
            id="nidn"
            class="form-control"
            value="{{ old('nidn', $dosen->nidn) }}"
            maxlength="20"
            required
        >
    </div>

    <div class="col-md-6 mb-3">
        <label for="nama" class="form-label">Nama Dosen</label>

        <input
            type="text"
            name="nama"
            id="nama"
            class="form-control"
            value="{{ old('nama', $dosen->nama) }}"
            maxlength="100"
            required
        >
    </div>

    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>

        <input
            type="email"
            name="email"
            id="email"
            class="form-control"
            value="{{ old('email', $dosen->email) }}"
            maxlength="150"
            required
        >
    </div>

    <div class="col-md-6 mb-3">
        <label for="no_hp" class="form-label">
            Nomor HP — opsional
        </label>

        <input
            type="text"
            name="no_hp"
            id="no_hp"
            class="form-control"
            value="{{ old('no_hp', $dosen->no_hp) }}"
            maxlength="20"
        >
    </div>

    <div class="col-12 mb-3">
        <label for="program_studi_id" class="form-label">
            Program Studi
        </label>

        <select
            name="program_studi_id"
            id="program_studi_id"
            class="form-select"
            required
        >
            <option value="">-- Pilih Program Studi --</option>

            @foreach ($programStudis as $prodi)
                <option
                    value="{{ $prodi->id }}"
                    @selected(
                        (string) old(
                            'program_studi_id',
                            $dosen->program_studi_id
                        ) === (string) $prodi->id
                    )
                >
                    {{ $prodi->nama
                        ?? $prodi->nama_prodi
                        ?? $prodi->nama_program_studi
                        ?? 'Prodi #' . $prodi->id }}
                </option>
            @endforeach
        </select>

        @if ($programStudis->isEmpty())
            <div class="text-danger mt-1">
                Isi data Program Studi terlebih dahulu.
            </div>
        @endif
    </div>

    <div class="col-12 mb-3">
        <label class="form-label">
            Mata Kuliah yang Diampu
        </label>

        <p class="small text-muted">
            Boleh memilih lebih dari satu mata kuliah.
        </p>

        @php
            $selectedIds = session()->hasOldInput()
                ? old('mata_kuliah_ids', [])
                : $selectedMataKuliahIds;
        @endphp

        <div class="border rounded p-3">
            @forelse ($mataKuliahs as $mk)
                <div class="form-check mb-2">
                    <input
                        type="checkbox"
                        name="mata_kuliah_ids[]"
                        id="mk_{{ $mk->id }}"
                        value="{{ $mk->id }}"
                        class="form-check-input"
                        @checked(
                            in_array(
                                (string) $mk->id,
                                array_map('strval', $selectedIds),
                                true
                            )
                        )
                    >

                    <label
                        for="mk_{{ $mk->id }}"
                        class="form-check-label"
                    >
                        {{ $mk->nama
                            ?? $mk->nama_mk
                            ?? $mk->nama_mata_kuliah
                            ?? 'MK #' . $mk->id }}
                    </label>
                </div>
            @empty
                <span class="text-muted">
                    Data mata kuliah belum tersedia.
                </span>
            @endforelse
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('dosen.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</div>