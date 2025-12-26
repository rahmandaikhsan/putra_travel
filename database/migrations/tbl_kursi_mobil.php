<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_kursi_mobil', function (Blueprint $table) {
            $table->id('id_kursi');
            $table->string('nomor_kursi', 5)->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_kursi_mobil');
    }
};
