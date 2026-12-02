<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meja_billiards', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_meja', 20)->unique();
            $table->string('nama_meja', 100);
            $table->string('tipe_meja', 30);
            $table->string('status', 30)->default('tersedia');
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meja_billiards');
    }
};
