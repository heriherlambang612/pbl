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
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->bigIncrements('id_log');
            $table->unsignedBigInteger('id_user')->nullable();
            $table->unsignedBigInteger('id_dokumen')->nullable();
            $table->enum('aktivitas', ['upload', 'edit', 'delete', 'download']);
            $table->timestamp('tanggal_aktivitas')->userCurrent();

            $table->foreign('id_user')
            ->references('id_user')->on('users')
            ->nullOnDelete()
            ->cascadeOnUpdate();
            
            $table->foreign('id_dokumen')
            ->references('id_dokumen')->on('dokumen')
            ->nullOnDelete()
            ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
