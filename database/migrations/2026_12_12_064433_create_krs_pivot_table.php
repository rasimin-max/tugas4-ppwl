<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('krs_pivot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->cascadeOnDelete();
            $table->foreignId('mata_kuliah_id')
                ->constrained('mata_kuliahs')
                ->restrictOnDelete();
            $table->string('tahun_akademik', 9);
            $table->enum('semester', ['ganjil', 'genap']);
            $table->enum('status', ['draft', 'diajukan', 'disetujui'])->default('draft');
            $table->timestamps();

            $table->unique(
                ['mahasiswa_id', 'mata_kuliah_id', 'tahun_akademik', 'semester'],
                'krs_pivot_unique',
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs_pivot');
    }
};
