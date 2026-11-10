<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable();
            $table->unsignedSmallInteger('angkatan')->nullable();
            $table->enum('status', ['aktif', 'cuti', 'lulus'])->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'angkatan', 'status']);
        });
    }
};