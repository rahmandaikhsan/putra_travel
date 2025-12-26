<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_penumpang', function (Blueprint $table) {
            $table->id('id_penumpang');
            $table->unsignedBigInteger('id_pemesanan');
            $table->unsignedBigInteger('kursi_id')->nullable();
            $table->string('nama_penumpang', 100);

            $table->foreign('id_pemesanan')->references('id_pemesanan')->on('tbl_pemesanan')->onDelete('cascade');
            $table->foreign('kursi_id')->references('id_kursi')->on('tbl_kursi_mobil')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_penumpang');
    }
};
