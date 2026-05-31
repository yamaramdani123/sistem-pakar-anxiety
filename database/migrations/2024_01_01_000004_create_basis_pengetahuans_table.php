<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('basis_pengetahuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gejala_id')->constrained('gejalas')->onDelete('cascade');
            $table->foreignId('gangguan_id')->constrained('gangguans')->onDelete('cascade');
            $table->decimal('nilai_cf_pakar', 5, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('basis_pengetahuans');
    }
};
