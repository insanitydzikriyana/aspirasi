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
        Schema::create('aspirasis', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 30);
            $table->string('kelas', 50);
            $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
            $table->string('lokasi', 120);
            $table->text('ket');
            $table->string('status', 20)->default('menunggu');
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->index('nis');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};
