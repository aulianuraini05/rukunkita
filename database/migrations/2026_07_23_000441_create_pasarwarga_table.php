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
        Schema::create('pasarwarga', function (Blueprint $table) {
            $table->id();

            $table->string('nama_produk');
            $table->string('kategori');
            $table->string('status_produk');
            $table->date('tanggal_diposting');
            $table->string('foto_produk')->nullable();
            $table->integer('stok');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 15, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasarwarga');
    }
};