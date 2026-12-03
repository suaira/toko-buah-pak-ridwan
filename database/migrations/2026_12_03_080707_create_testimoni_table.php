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
        Schema::create('testimoni', function (Blueprint $table) {
        $table->id('id_testimoni');
        $table->unsignedBigInteger('id_pelanggan')->unique();
        $table->string('nama_tampil');
        $table->unsignedTinyInteger('rating')->default(5);
        $table->text('isi');
        $table->boolean('tampil')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimoni');
    }
};
