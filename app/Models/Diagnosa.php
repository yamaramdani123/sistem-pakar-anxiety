<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnosa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_user',
        'usia',
        'jenis_kelamin',
        'hasil_gangguan',
        'gangguan_id',
        'nilai_cf',
        'dass_depression_score',
        'dass_anxiety_score',
        'dass_stress_score',
        'dass_depression_severity',
        'dass_anxiety_severity',
        'dass_stress_severity',
    ];

    public function detailDiagnosas()
    {
        return $this->hasMany(DetailDiagnosa::class);
    }

    public function gangguan()
    {
        return $this->belongsTo(Gangguan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
