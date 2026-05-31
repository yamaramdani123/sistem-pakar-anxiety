<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use App\Models\SelfHelp;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('dashboard', ['riwayat' => collect([])]);
        }

        $riwayat = Diagnosa::where('user_id', $user->id)
            ->orderBy('created_at')
            ->get(['created_at', 'nilai_cf', 'hasil_gangguan', 'gangguan_id', 'dass_depression_score', 'dass_anxiety_score', 'dass_stress_score']);

        $latest = $riwayat->last();
        $selfHelps = collect();
        if ($latest && $latest->gangguan_id) {
            $selfHelps = SelfHelp::active()
                ->whereHas('gangguans', fn($q) => $q->where('gangguan_id', $latest->gangguan_id))
                ->orderBy('urutan')
                ->get();
        }

        $chartLabels = $riwayat->map(fn($r) => $r->created_at->format('d M'))->toJson();
        $chartCf = $riwayat->map(fn($r) => round($r->nilai_cf * 100, 1))->toJson();
        $chartDepression = $riwayat->map(fn($r) => $r->dass_depression_score ?? 0)->toJson();
        $chartAnxiety = $riwayat->map(fn($r) => $r->dass_anxiety_score ?? 0)->toJson();
        $chartStress = $riwayat->map(fn($r) => $r->dass_stress_score ?? 0)->toJson();

        return view('dashboard', compact(
            'riwayat', 'chartLabels', 'chartCf',
            'chartDepression', 'chartAnxiety', 'chartStress',
            'selfHelps'
        ));
    }
}