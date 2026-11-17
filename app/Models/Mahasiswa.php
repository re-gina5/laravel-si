<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_studi_id',
        'nim',
        'nama',
        'email',
        'no_hp',
        'angkatan',
        'status',
    ];

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function mataKuliahs()
    {
        return $this->belongsToMany(
            MataKuliah::class,
            'mahasiswa_mata_kuliah',
            'mahasiswa_id',
            'mata_kuliah_id'
        )
            ->withPivot([
                'semester',
                'tahun_akademik',
            ])
            ->withTimestamps();
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(MahasiswaDokumen::class);
    }
}