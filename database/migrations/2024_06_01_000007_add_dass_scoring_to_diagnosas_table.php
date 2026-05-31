<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diagnosas', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->after('id');
            $table->foreignId('gangguan_id')->nullable()->constrained()->nullOnDelete()->after('hasil_gangguan');
            $table->integer('dass_depression_score')->nullable()->after('nilai_cf');
            $table->integer('dass_anxiety_score')->nullable()->after('dass_depression_score');
            $table->integer('dass_stress_score')->nullable()->after('dass_anxiety_score');
            $table->string('dass_depression_severity')->nullable()->after('dass_stress_score');
            $table->string('dass_anxiety_severity')->nullable()->after('dass_depression_severity');
            $table->string('dass_stress_severity')->nullable()->after('dass_anxiety_severity');
        });
    }

    public function down(): void
    {
        Schema::table('diagnosas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('gangguan_id');
            $table->dropColumn([
                'dass_depression_score',
                'dass_anxiety_score',
                'dass_stress_score',
                'dass_depression_severity',
                'dass_anxiety_severity',
                'dass_stress_severity',
            ]);
        });
    }
};
