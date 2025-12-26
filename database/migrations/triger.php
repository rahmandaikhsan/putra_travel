<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('pemesanan_id');
            $table->string('kode_pembayaran', 50)->unique();
            $table->decimal('tot_bayar', 10, 2);
            $table->enum('metode_pembayaran', ['transfer_bank', 'e-wallet'])->default('transfer_bank');
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->dateTime('tanggal_pembayaran')->nullable();
            $table->dateTime('batas_waktu')->nullable();
            $table->enum('status_pembayaran', ['menunggu', 'dikonfirmasi', 'kadaluarsa', 'dibatalkan'])->default('menunggu');

            $table->foreign('pemesanan_id')->references('id_pemesanan')->on('tbl_pemesanan')->onDelete('cascade')->onUpdate('cascade');
        });

        // Trigger AFTER INSERT
        DB::unprepared("
            CREATE TRIGGER trg_after_insert_pembayaran
            AFTER INSERT ON tbl_pembayaran
            FOR EACH ROW
            BEGIN
                UPDATE tbl_pemesanan
                SET status_pemesanan = 'pending'
                WHERE id_pemesanan = NEW.pemesanan_id;
            END
        ");

        // Trigger AFTER UPDATE
        DB::unprepared("
            CREATE TRIGGER trg_after_update_pembayaran
            AFTER UPDATE ON tbl_pembayaran
            FOR EACH ROW
            BEGIN
                IF NEW.status_pembayaran = 'dikonfirmasi' THEN
                    UPDATE tbl_pemesanan
                    SET status_pemesanan = 'completed'
                    WHERE id_pemesanan = NEW.pemesanan_id;
                ELSEIF NEW.status_pembayaran IN ('dibatalkan','kadaluarsa') THEN
                    UPDATE tbl_pemesanan
                    SET status_pemesanan = 'canceled'
                    WHERE id_pemesanan = NEW.pemesanan_id;
                ELSEIF NEW.status_pembayaran = 'menunggu' THEN
                    UPDATE tbl_pemesanan
                    SET status_pemesanan = 'pending'
                    WHERE id_pemesanan = NEW.pemesanan_id;
                END IF;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS trg_after_insert_pembayaran");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_after_update_pembayaran");

        Schema::dropIfExists('tbl_pembayaran');
    }
};
