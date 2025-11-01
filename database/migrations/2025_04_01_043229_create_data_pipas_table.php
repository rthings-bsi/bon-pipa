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
        Schema::create('data_pipas', function (Blueprint $table) {
            $table->id();
            $table->string('customer',50)->nullable();
            $table->string('kode_material', 25);
            $table->string('dia_inch', 10)->nullable();
            $table->string('diameter', 15);
            $table->decimal('tebal', 10);
            $table->string('panjang', 10);
            $table->string('deskripsi', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_pipas');
    }
};
