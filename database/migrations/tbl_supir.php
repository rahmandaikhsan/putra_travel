<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_supir', function (Blueprint $table) {
            $table->id('id_supir');
            $table->string('nama_supir', 100);
            $table->string('no_hp', 20)->nullable();
            $table->string('no_sim', 50)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->string('photo', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_supir');
    }
};
