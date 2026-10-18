<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDosenRequest;
use App\Http\Requests\UpdateDosenRequest;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    public function index()
{
    $dosens = Dosen::with([
        'programStudi',
        'mataKuliahs',
    ])
        ->orderBy('nama')
        ->paginate(10);

    return view('dosen.index', compact('dosens'));
}

    public function create()
    {
        $dosen = new Dosen();

        $programStudis = ProgramStudi::all();
        $mataKuliahs = MataKuliah::all();
        $selectedMataKuliahIds = [];

        return view('dosen.create', compact(
            'dosen',
            'programStudis',
            'mataKuliahs',
            'selectedMataKuliahIds'
        ));
    }

    public function store(StoreDosenRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $dosen = Dosen::create([
                'program_studi_id' => $data['program_studi_id'],
                'nidn' => $data['nidn'],
                'nama' => $data['nama'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'] ?? null,
            ]);

            $dosen->mataKuliahs()->sync(
                $data['mata_kuliah_ids'] ?? []
            );
        });

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function show(Dosen $dosen)
    {
        $dosen->load([
            'programStudi',
            'mataKuliahs',
        ]);

        return view('dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen)
    {
        $programStudis = ProgramStudi::all();
        $mataKuliahs = MataKuliah::all();

        $selectedMataKuliahIds = $dosen->mataKuliahs()
            ->pluck('mata_kuliahs.id')
            ->all();

        return view('dosen.edit', compact(
            'dosen',
            'programStudis',
            'mataKuliahs',
            'selectedMataKuliahIds'
        ));
    }

    public function update(
        UpdateDosenRequest $request,
        Dosen $dosen
    ) {
        $data = $request->validated();

        DB::transaction(function () use ($dosen, $data) {
            $dosen->update([
                'program_studi_id' => $data['program_studi_id'],
                'nidn' => $data['nidn'],
                'nama' => $data['nama'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'] ?? null,
            ]);

            $dosen->mataKuliahs()->sync(
                $data['mata_kuliah_ids'] ?? []
            );
        });

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        DB::transaction(function () use ($dosen) {
            $dosen->mataKuliahs()->detach();
            $dosen->delete();
        });

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}