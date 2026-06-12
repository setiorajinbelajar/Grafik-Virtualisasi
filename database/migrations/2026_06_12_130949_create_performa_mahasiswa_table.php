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
        Schema::create('performa_mahasiswa', function (Blueprint $table) {

            $table->id('id_mahasiswa');

            $table->string('nama');

            $table->integer('semester');

            $table->integer('nilai');

            $table->enum('status', [
                'Lulus',
                'Tidak Lulus'
            ]);

            $table->timestamps();

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performa_mahasiswa');
    }

};