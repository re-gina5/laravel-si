<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MahasiswaDokumen extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'uploaded_by',
        'kategori',
        'nama_asli',
        'disk',
        'path',
        'mime_type',
        'ukuran',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}