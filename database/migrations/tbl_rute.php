<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_rute', function (Blueprint $table) {
            $table->id('id_rute');
            $table->string('kode_rute', 10)->unique();
            $table->string('kota_asal', 100);
            $table->string('kota_tujuan', 100);
            $table->decimal('harga', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_rute');
    }
};
