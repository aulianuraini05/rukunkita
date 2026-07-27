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
        Schema::create('aset_inventaris', function (Blueprint $table) {
            $table->id();

            $table->string('nama_aset');
            $table->string('jenis_aset');
            $table->integer('jumlah');
            $table->string('kondisi');
            $table->date('tanggal_perolehan')->nullable();
            $table->string('sumber_dana')->nullable();
            $table->string('lokasi')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_inventaris');
    }
};