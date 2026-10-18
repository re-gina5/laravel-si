<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('mahasiswas', 'no_hp')) {
            Schema::table('mahasiswas', function (Blueprint $table) {
                $table->string('no_hp', 20)->nullable();
            });
        }

        if (!Schema::hasColumn('mahasiswas', 'angkatan')) {
            Schema::table('mahasiswas', function (Blueprint $table) {
                $table->unsignedSmallInteger('angkatan')->nullable();
            });
        }

        if (!Schema::hasColumn('mahasiswas', 'status')) {
            Schema::table('mahasiswas', function (Blueprint $table) {
                $table->enum('status', [
                    'aktif',
                    'cuti',
                    'lulus',
                ])->default('aktif');
            });
        }
    }

    public function down(): void
    {
        // Kolom dipertahankan karena dapat berasal dari migration lain.
    }
};