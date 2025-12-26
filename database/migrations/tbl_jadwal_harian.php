<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_jadwal_harian', function (Blueprint $table) {
            $table->id('id_jadwal_harian');
            $table->unsignedBigInteger('jadwal_id');
            $table->unsignedBigInteger('mobil_id');
            $table->date('tanggal');
            $table->enum('status', ['berangkat', 'pending', 'batal'])->default('pending');

            $table->foreign('jadwal_id')->references('id_jadwal')->on('tbl_jadwal')->onDelete('cascade');
            $table->foreign('mobil_id')->references('id_mobil')->on('tbl_mobil')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_jadwal_harian');
    }
};
