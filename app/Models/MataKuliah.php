<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'sks',
    ];

    public function mahasiswas()
    {
        return $this->belongsToMany(
            Mahasiswa::class,
            'mahasiswa_mata_kuliah',
            'mata_kuliah_id',
            'mahasiswa_id'
        )
            ->withPivot([
                'semester',
                'tahun_akademik',
            ])
            ->withTimestamps();
    }
    public function dosens()
{
    return $this->belongsToMany(
        Dosen::class,
        'dosen_mata_kuliah',
        'mata_kuliah_id',
        'dosen_id'
    )->withTimestamps();
}
}