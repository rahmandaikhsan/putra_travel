<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_mobil', function (Blueprint $table) {
            $table->id('id_mobil');
            $table->unsignedBigInteger('supir_id')->nullable();
            $table->string('nama_mobil', 100);
            $table->string('no_plat', 20)->unique();
            $table->integer('kursi_total');
            $table->enum('status', ['tersedia', 'perbaikan', 'tidak_aktif'])->default('tersedia');

            $table->foreign('supir_id')
                ->references('id_supir')
                ->on('tbl_supir')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_mobil');
    }
};
