<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa_mata_kuliah', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->foreignId('mata_kuliah_id')
                ->constrained('mata_kuliahs')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('semester');
            $table->string('tahun_akademik', 9);

            $table->timestamps();

            $table->unique([
                'mahasiswa_id',
                'mata_kuliah_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa_mata_kuliah');
    }
};