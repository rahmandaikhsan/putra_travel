<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_jadwal', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->unsignedBigInteger('rute_id');
            $table->time('jam_berangkat')->default('16:00:00');
            $table->integer('kursi_total');
            $table->decimal('harga', 10, 2);
            $table->enum('status', ['Tersedia', 'Tidak Tersedia'])->nullable();

            $table->foreign('rute_id')
                ->references('id_rute')
                ->on('tbl_rute')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_jadwal');
    }
};
