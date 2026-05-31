<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gangguan_self_help', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gangguan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('self_help_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gangguan_self_help');
    }
};