<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik')->unique(); // Ini kolom yang tadi error
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jk', 1); // L atau P
            $table->text('alamat');
            $table->string('ortu');
            $table->string('hp');
            $table->string('pendidikan');
            // Kolom untuk menyimpan path/nama file
            $table->string('kk')->nullable();
            $table->string('akta')->nullable();
            $table->string('ijazah')->nullable();
            $table->string('foto')->nullable();
            // Status pendaftaran
            $table->string('status')->default('Diproses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};