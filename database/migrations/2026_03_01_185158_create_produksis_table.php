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
        Schema::create('produksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->string('nama_pelanggan')->nullable();
            $table->tinyInteger('jenis_kain'); // 1: Katun, 2: Polyester, 3: Drill, 4: Taslan, 5: Lainnya
            $table->tinyInteger('ukuran_desain'); // 1: Kecil, 2: Sedang, 3: Besar, 4: Sangat Besar
            $table->integer('jumlah_warna');
            $table->decimal('stitch_count', 8, 2); // in thousands
            $table->integer('jumlah_pesanan');
            $table->tinyInteger('kompleksitas'); // 1: Sederhana, 2: Menengah, 3: Kompleks
            $table->decimal('aktual_jam', 8, 2)->nullable();
            $table->decimal('prediksi_jam', 8, 2)->nullable();
            $table->decimal('error', 8, 2)->nullable();
            $table->string('status')->default('Terjadwal'); // Selesai, Proses, Terjadwal
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produksis');
    }
};
