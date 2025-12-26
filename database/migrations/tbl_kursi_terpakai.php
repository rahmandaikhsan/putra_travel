<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_kursi_terpakai', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_id');
            $table->date('tanggal_keberangkatan');
            $table->unsignedBigInteger('kursi_id');
            $table->unsignedBigInteger('penumpang_id');
            $table->enum('status', ['booked', 'terpakai', 'dibatalkan'])->default('booked');
            $table->integer('kursi_tersedia')->default(0);

            $table->unique(['jadwal_id', 'kursi_id']);
            $table->unique(['jadwal_id', 'kursi_id', 'tanggal_keberangkatan']);

            $table->foreign('jadwal_id')->references('id_jadwal')->on('tbl_jadwal')->onDelete('cascade');
            $table->foreign('kursi_id')->references('id_kursi')->on('tbl_kursi_mobil')->onDelete('cascade');
            $table->foreign('penumpang_id')->references('id_penumpang')->on('tbl_penumpang')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_kursi_terpakai');
    }
};
