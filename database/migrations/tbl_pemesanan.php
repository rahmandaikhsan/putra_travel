<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->string('kode_pemesanan', 100)->unique();
            $table->string('kode_booking', 100);
            $table->unsignedBigInteger('users_id')->nullable();
            $table->unsignedBigInteger('jadwal_id');
            $table->dateTime('tanggal_pemesanan')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->date('tanggal_keberangkatan')->nullable();
            $table->string('nama_pemesan', 100);
            $table->string('email_pemesan', 100);
            $table->string('no_telp', 20);
            $table->integer('total_penumpang');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status_pemesanan', ['pending', 'completed', 'canceled'])->default('pending');
            $table->string('metode_pembayaran', 50)->nullable();

            $table->foreign('users_id')->references('id')->on('tbl_users')->onDelete('set null');
            $table->foreign('jadwal_id')->references('id_jadwal')->on('tbl_jadwal')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pemesanan');
    }
};
