<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMahasiswaDokumenRequest;
use App\Http\Requests\StoreMahasiswaFotoRequest;
use App\Models\Mahasiswa;
use App\Models\MahasiswaDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class MahasiswaFileController extends Controller
{
    public function storeFoto(
        StoreMahasiswaFotoRequest $request,
        Mahasiswa $mahasiswa
    ): RedirectResponse {
        $path = $request->file('foto')->store(
            'mahasiswa/foto/' . $mahasiswa->id,
            'public'
        );

        if (!is_string($path)) {
            throw new RuntimeException('Foto gagal disimpan.');
        }

        $fotoLama = $mahasiswa->foto_path;

        try {
            $mahasiswa->foto_path = $path;
            $mahasiswa->save();
        } catch (Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        // Hapus foto lama setelah lokasi foto baru tersimpan di database.
        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        Log::info('Foto mahasiswa diperbarui', [
            'mahasiswa_id' => $mahasiswa->id,
        ]);

        return back()->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroyFoto(
        Mahasiswa $mahasiswa
    ): RedirectResponse {
        Gate::authorize('update', $mahasiswa);

        $fotoLama = $mahasiswa->foto_path;

        $mahasiswa->foto_path = null;
        $mahasiswa->save();

        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function storeDokumen(
        StoreMahasiswaDokumenRequest $request,
        Mahasiswa $mahasiswa
    ): RedirectResponse {
        $file = $request->file('dokumen');

        $path = $file->store(
            'mahasiswa/dokumen/' . $mahasiswa->id,
            'local'
        );

        if (!is_string($path)) {
            throw new RuntimeException('Dokumen gagal disimpan.');
        }

        try {
            $mahasiswa->dokumens()->create([
                'uploaded_by' => $request->user()->id,
                'kategori' => $request->validated('kategori'),
                'nama_asli' => mb_substr(
                    $file->getClientOriginalName(),
                    0,
                    255
                ),
                'disk' => 'local',
                'path' => $path,
                'mime_type' => $file->getMimeType() ?: 'application/pdf',
                'ukuran' => $file->getSize(),
            ]);
        } catch (Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        Log::info('Dokumen mahasiswa ditambahkan', [
            'mahasiswa_id' => $mahasiswa->id,
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

    public function downloadDokumen(
        Mahasiswa $mahasiswa,
        MahasiswaDokumen $dokumen
    ): StreamedResponse {
        Gate::authorize('view', $mahasiswa);

        // Dokumen harus benar-benar milik mahasiswa pada URL.
        abort_unless(
            (int) $dokumen->mahasiswa_id === (int) $mahasiswa->id,
            404
        );

        abort_unless(
            Storage::disk('local')->exists($dokumen->path),
            404
        );

        $namaUnduhan = 'dokumen-mahasiswa-' . $dokumen->id . '.pdf';

        return Storage::disk('local')->download(
            $dokumen->path,
            $namaUnduhan,
            [
                'Content-Type' => 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function destroyDokumen(
        Mahasiswa $mahasiswa,
        MahasiswaDokumen $dokumen
    ): RedirectResponse {
        Gate::authorize('update', $mahasiswa);

        abort_unless(
            (int) $dokumen->mahasiswa_id === (int) $mahasiswa->id,
            404
        );

        $path = $dokumen->path;
        $dokumenId = $dokumen->id;

        $dokumen->delete();

        if (!Storage::disk('local')->delete($path)) {
            Log::warning('File yatim memerlukan pembersihan', [
                'dokumen_id' => $dokumenId,
            ]);
        }

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}