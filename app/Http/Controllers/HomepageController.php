<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Gangguan;
use App\Models\Diagnosa;

class HomepageController extends Controller
{
    public function index()
    {
        $totalGejala = Gejala::count();
        $totalGangguan = Gangguan::count();
        $totalDiagnosa = Diagnosa::count();
        return view('home.index', compact('totalGejala', 'totalGangguan', 'totalDiagnosa'));
    }

    public function informasi()
    {
        $gangguan = Gangguan::all();
        return view('informasi.index', compact('gangguan'));
    }
}
