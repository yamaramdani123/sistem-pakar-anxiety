<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gangguans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_gangguan', 10)->unique();
            $table->string('nama_gangguan');
            $table->text('deskripsi');
            $table->text('solusi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gangguans');
    }
};
