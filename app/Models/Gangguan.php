<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gangguan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_gangguan',
        'nama_gangguan',
        'deskripsi',
        'solusi',
    ];

    public function basisPengetahuans()
    {
        return $this->hasMany(BasisPengetahuan::class);
    }

    public function selfHelps()
    {
        return $this->belongsToMany(SelfHelp::class, 'gangguan_self_help');
    }
}
