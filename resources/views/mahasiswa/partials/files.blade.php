<section class="row g-4 mt-3">
    {{-- Foto publik --}}
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header">Foto Mahasiswa</div>

            <div class="card-body">
                @if ($mahasiswa->foto_path)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($mahasiswa->foto_path) }}"
                        alt="Foto mahasiswa"
                        class="img-fluid rounded mb-3"
                        style="max-height: 300px;"
                    >
                @else
                    <p class="text-muted">Belum ada foto.</p>
                @endif

                @can('update', $mahasiswa)
                    <form
                        method="POST"
                        action="{{ route('mahasiswa.foto.store', $mahasiswa) }}"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <label for="foto" class="form-label">
                            Foto JPG/PNG/WebP, maksimal 2 MB
                        </label>

                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            accept="image/jpeg,image/png,image/webp"
                            class="form-control @error('foto') is-invalid @enderror"
                            required
                        >

                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary mt-2">
                            Simpan Foto
                        </button>
                    </form>

                    @if ($mahasiswa->foto_path)
                        <form
                            method="POST"
                            action="{{ route('mahasiswa.foto.destroy', $mahasiswa) }}"
                            class="mt-2"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline-danger">
                                Hapus Foto
                            </button>
                        </form>
                    @endif
                @endcan
            </div>
        </div>
    </div>

    {{-- Dokumen privat --}}
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">Dokumen Pendukung (Privat)</div>

            <div class="card-body">
                @can('update', $mahasiswa)
                    <form
                        method="POST"
                        action="{{ route('mahasiswa.dokumen.store', $mahasiswa) }}"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <label for="kategori" class="form-label">
                            Kategori
                        </label>

                        <select
                            name="kategori"
                            id="kategori"
                            class="form-select @error('kategori') is-invalid @enderror"
                            required
                        >
                            <option value="ktm" @selected(old('kategori') === 'ktm')>
                                KTM
                            </option>
                            <option value="surat" @selected(old('kategori') === 'surat')>
                                Surat
                            </option>
                            <option value="lainnya" @selected(old('kategori') === 'lainnya')>
                                Lainnya
                            </option>
                        </select>

                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <label for="dokumen" class="form-label mt-3">
                            Dokumen PDF, maksimal 5 MB
                        </label>

                        <input
                            type="file"
                            name="dokumen"
                            id="dokumen"
                            accept="application/pdf"
                            class="form-control @error('dokumen') is-invalid @enderror"
                            required
                        >

                        @error('dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary mt-2">
                            Unggah Dokumen
                        </button>
                    </form>
                @endcan

                <hr>

                @forelse ($mahasiswa->dokumens as $dokumen)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">
                        <div>
                            <strong>{{ $dokumen->nama_asli }}</strong>

                            <div class="small text-muted">
                                {{ strtoupper($dokumen->kategori) }}
                                · {{ round($dokumen->ukuran / 1024) }} KB
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a
                                href="{{ route('mahasiswa.dokumen.download', [$mahasiswa, $dokumen]) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Unduh
                            </a>

                            @can('update', $mahasiswa)
                                <form
                                    method="POST"
                                    action="{{ route('mahasiswa.dokumen.destroy', [$mahasiswa, $dokumen]) }}"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Hapus
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada dokumen.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>