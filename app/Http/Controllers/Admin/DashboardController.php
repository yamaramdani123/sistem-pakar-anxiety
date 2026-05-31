<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use App\Models\Gejala;
use App\Models\Gangguan;
use App\Models\BasisPengetahuan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGejala = Gejala::count();
        $totalGangguan = Gangguan::count();
        $totalBasisPengetahuan = BasisPengetahuan::count();
        $totalDiagnosa = Diagnosa::count();

        $diagnosaTerbaru = Diagnosa::latest()->take(5)->get();

        $statistikBulanan = Diagnosa::select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $statistikGangguan = Diagnosa::select('hasil_gangguan', DB::raw('COUNT(*) as total'))
            ->groupBy('hasil_gangguan')
            ->orderBy('total', 'desc')
            ->get();

        $chartBulan = [];
        $chartTotal = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartBulan[] = date('F', mktime(0, 0, 0, $i, 1));
            $found = $statistikBulanan->firstWhere('bulan', $i);
            $chartTotal[] = $found ? $found->total : 0;
        }

        $chartGangguan = $statistikGangguan->pluck('total')->toArray();
        $chartLabelGangguan = $statistikGangguan->pluck('hasil_gangguan')->toArray();

        return view('admin.dashboard.index', compact(
            'totalGejala',
            'totalGangguan',
            'totalBasisPengetahuan',
            'totalDiagnosa',
            'diagnosaTerbaru',
            'chartBulan',
            'chartTotal',
            'chartGangguan',
            'chartLabelGangguan'
        ));
    }
}
