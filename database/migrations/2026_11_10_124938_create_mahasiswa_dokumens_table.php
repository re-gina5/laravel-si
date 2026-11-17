<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa_dokumens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('kategori', 30);
            $table->string('nama_asli');
            $table->string('disk', 30)->default('local');
            $table->string('path')->unique();
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('ukuran');
            $table->timestamps();

            $table->index(['mahasiswa_id', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa_dokumens');
    }
};