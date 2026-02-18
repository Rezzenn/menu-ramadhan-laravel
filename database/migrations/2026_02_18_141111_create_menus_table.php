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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->integer('hari_ke'); // Menyimpan angka 1 sampai 30
            $table->string('kategori'); // Sahur, Berbuka, atau Takjil
            $table->string('nama_menu'); // Nama makanan/minumannya
            $table->text('deskripsi')->nullable(); // Resep atau keterangan (boleh dikosongkan)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};