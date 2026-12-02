<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_tambahans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sesi_billing_id')->constrained('sesi_billings')->cascadeOnDelete();
            $table->string('nama_item', 100);
            $table->string('kategori', 50)->default('aksesoris');
            $table->unsignedBigInteger('harga_satuan');
            $table->unsignedInteger('jumlah');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_tambahans');
    }
};
