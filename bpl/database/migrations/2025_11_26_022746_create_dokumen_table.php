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
        Schema::create('dokumen', function (Blueprint $table) {
            $table->bigIncrements('id_dokumen');
            $table->string('judul_dokumen', 200);
            $table->string('nomor_dokumen', 50)->nullable();
            $table->unsignedBigInteger('id_kategori')->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->date('tanggal_dokumen')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->enum('status', ['masuk', 'keluar', 'internal']);
            $table->timestamps();

            $table->foreign('id_kategori')
            ->references('id_kategori')->on('kategori_dokumen')
            ->nullOnDelete()
            ->cascadeOnUpdate();
            
            $table->foreign('id_user')
            ->references('id_user')->on('users')
            ->nullOnDelete()
            ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};
