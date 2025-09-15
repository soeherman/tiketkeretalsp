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
        Schema::create('tikets', function (Blueprint $table) {
            $table->id();
            $table->string('namakereta');
            $table->string('dari');
            $table->string('ke');
            $table->enum('kelas',['Eksekutif','Bisnis','Ekonomi']);
            $table->string('jamberangkat');
            $table->string('durasi');
            $table->string('jamtiba');
            $table->integer('harga');
            $table->integer('kouta');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tikets');
    }
};
