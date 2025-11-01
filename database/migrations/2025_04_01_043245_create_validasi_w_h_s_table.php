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
        Schema::create('validasi_wh', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->nullable()->change();
            $table->foreignId('bon_pipas_id')->constrained('bon_pipas')->onDelete('cascade');
            $table->time('jam_penyerahan_pipa')->nullable();
            $table->time('jam_pengembalian_pipa')->nullable();
            $table->string('act_return_pipa')->nullable();
            $table->string('karu_wh')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('validasi_wh');
    }
};
