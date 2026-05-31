<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnosas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_user');
            $table->integer('usia');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('hasil_gangguan')->nullable();
            $table->decimal('nilai_cf', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnosas');
    }
};
