<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_iurans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->decimal('nominal', 12, 2);
            $table->enum('satuan', ['rupiah', 'kg'])->default('rupiah');
            $table->enum('periode', ['harian', '2mingguan', 'bulanan']);
            $table->enum('penyetuju', ['bendahara', 'admin']);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_iurans');
    }
};

