<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $mahasiswas = Mahasiswa::query()
            ->with('programStudi')
            ->withCount('mataKuliahs')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        $mahasiswa = new Mahasiswa();

        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view(
            'mahasiswa.create',
            compact('mahasiswa', 'programStudis')
        );
    }

    public function store(StoreMahasiswaRequest $request)
    {
        $mahasiswa = Mahasiswa::create($request->validated());

        Log::info('Mahasiswa ditambahkan', [
            'mahasiswa_id' => $mahasiswa->id,
        ]);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load([
            'programStudi',
            'mataKuliahs',
        ]);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view(
            'mahasiswa.edit',
            compact('mahasiswa', 'programStudis')
        );
    }

    public function update(
        UpdateMahasiswaRequest $request,
        Mahasiswa $mahasiswa
    ) {
        $mahasiswa->update($request->validated());

        Log::info('Mahasiswa diperbarui', [
            'mahasiswa_id' => $mahasiswa->id,
        ]);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswaId = $mahasiswa->id;

        $mahasiswa->delete();

        Log::info('Mahasiswa dihapus', [
            'mahasiswa_id' => $mahasiswaId,
        ]);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}