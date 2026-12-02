<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_billings', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_sesi', 40)->unique();
            $table->foreignId('meja_billiard_id')->constrained('meja_billiards')->cascadeOnDelete();
            $table->string('nama_pelanggan', 120);
            $table->string('no_hp', 25)->nullable();
            $table->boolean('is_member')->default(false);
            $table->string('mode_tarif', 20)->default('hourly');
            $table->unsignedInteger('durasi_menit');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->string('status', 30)->default('aktif');
            $table->unsignedBigInteger('total_sewa_meja')->default(0);
            $table->unsignedBigInteger('total_item_tambahan')->default(0);
            $table->unsignedBigInteger('diskon_total')->default(0);
            $table->unsignedBigInteger('pajak_hiburan')->default(0);
            $table->unsignedBigInteger('grand_total')->default(0);
            $table->unsignedBigInteger('jumlah_bayar')->default(0);
            $table->unsignedBigInteger('kembalian')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_billings');
    }
};
