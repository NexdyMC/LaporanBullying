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
        Schema::create('laporan_terlapor', function (Blueprint $table) {
            $table->foreignId('laporan_id')
                ->constrained('laporan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('terlapor_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->timestamps();

            $table->primary(['laporan_id', 'terlapor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_terlapor');
    }
};
