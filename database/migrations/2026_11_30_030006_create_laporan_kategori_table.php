<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_kategori', function (Blueprint $table) {
            $table->foreignId('laporan_id')
                ->constrained('laporan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('kategori_id')
                ->constrained('kategori')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->timestamps();

            $table->primary(['laporan_id', 'kategori_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kategori');
    }
};
