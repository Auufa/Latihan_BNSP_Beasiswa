<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('beasiswa', function (Blueprint $table) {
        $table->id();
        $table->string('Nama');
        $table->string('Email');
        $table->string('Nomor_Hp');
        $table->integer('Semester_Ini');
        $table->decimal('Ipk_Terakhir', 3, 2);
        $table->string('Pilihan_Beasiswa');
        $table->string('Berkas');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beasiswa');
    }
};
