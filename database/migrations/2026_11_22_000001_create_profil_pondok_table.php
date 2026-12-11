<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_pondok', function (Blueprint $table) {
            $table->id();
            $table->string('bagian', 50)->unique(); // sambutan, sejarah, visi, misi, arti_nama, kontak, fasilitas, pendaftaran
            $table->string('judul');
            $table->longText('isi');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_pondok');
    }
};

