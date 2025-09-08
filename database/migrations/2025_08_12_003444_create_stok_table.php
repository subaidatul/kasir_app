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
        Schema::create('stok', function (Blueprint $table) {
            $table->id(); // Ini akan menjadi 'no'
            $table->foreignId('unit_usaha_id')->constrained('unit_usaha')->onDelete('cascade');
            $table->string('nama_barang');
            $table->string('satuan');
            $table->integer('stok_masuk')->default(0);
            $table->integer('stok_keluar')->default(0);
            $table->integer('sisa')->default(0);
            $table->decimal('harga', 10, 2);
            $table->decimal('total', 10, 2)->default(0);
            
            // Relasi dengan tabel lain
            $table->foreignId('pengeluaran_id')->nullable()->constrained('pengeluaran')->onDelete('set null');
            $table->foreignId('pendapatan_id')->nullable()->constrained('pendapatan')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok');
    }
};
