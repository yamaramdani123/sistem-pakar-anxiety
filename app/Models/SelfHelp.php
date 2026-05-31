<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelfHelp extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tipe',
        'icon',
        'link',
        'embed_url',
        'urutan',
        'is_active',
    ];

    public function gangguans()
    {
        return $this->belongsToMany(Gangguan::class, 'gangguan_self_help');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }
}