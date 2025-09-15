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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penumpang_id');
            $table->unsignedBigInteger('tiket_id');
            $table->dateTime('tanggalpesan');
            $table->integer('jumlahpenumpang');
            $table->integer('totalbayar');
            $table->date('tanggalberangkat');
            $table->timestamps();

            $table->foreign('penumpang_id')->references('id')->on('penumpangs');
            $table->foreign('tiket_id')->references('id')->on('tikets'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
