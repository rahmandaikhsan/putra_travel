<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_users', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('no_telp', 20)->nullable();
            $table->string('password', 255);
            $table->enum('role', ['admin', 'customer'])->default('customer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_users');
    }
};
