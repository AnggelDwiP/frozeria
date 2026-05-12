<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 200);
            $table->foreignId('kategori_id')->nullable()->constrained('kategoris')->onUpdate('cascade')->onDelete('set null');
            $table->integer('jumlah_stok')->default(0);
            $table->integer('stok_minimum')->default(20);
            $table->string('satuan', 50)->default('pcs');
            $table->bigInteger('harga_jual')->default(0);
            $table->bigInteger('harga_beli')->default(0);
            $table->string('berat_ukuran', 100)->nullable();
            $table->string('lokasi_simpan', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
