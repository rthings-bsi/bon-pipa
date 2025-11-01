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
        Schema::create('bon_pipas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->unsignedBigInteger('no_order');
            $table->string('work_center', 50);
            $table->string('customer', 50)->nullable();
            $table->json('batch_details')->nullable();
            $table->string('kode_material', 25);
            $table->string('dia_inch', 10)->nullable();
            $table->string('diameter', 10);
            $table->decimal('tebal', 10, 2);
            $table->string('deskripsi');
            $table->string('panjang', 10);
            $table->string('bon_pipa', 10)->nullable();
            $table->string('digunakan_untuk', 15);
            $table->string('jam_kerja', 20);
            $table->time('jam_bon_pipa')->nullable();
            $table->time('jam_penerimaan_pipa')->nullable();
            $table->string('karu_repro', 50)->nullable();
            $table->string('keterangan', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bon_pipas');
    }
};
