<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_harian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barang')->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('stok_awal', 12, 2)->default(0);
            $table->decimal('barang_masuk', 12, 2)->default(0);
            $table->decimal('barang_terpakai', 12, 2)->default(0);
            $table->decimal('stok_sisa', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['barang_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_harian');
    }
};
