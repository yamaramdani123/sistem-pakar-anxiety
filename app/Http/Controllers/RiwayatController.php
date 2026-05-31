<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = Diagnosa::with('detailDiagnosas.gejala', 'gangguan');

        if (auth()->check() && !auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_user', 'like', "%{$search}%")
                  ->orWhere('hasil_gangguan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('tingkat')) {
            $tingkat = $request->tingkat;
            $query->where(function ($q) use ($tingkat) {
                $q->where('dass_depression_severity', $tingkat)
                  ->orWhere('dass_anxiety_severity', $tingkat)
                  ->orWhere('dass_stress_severity', $tingkat);
            });
        }

        $riwayat = $query->latest()->paginate(10)->withQueryString();

        return view('riwayat.index', compact('riwayat'));
    }

    public function show(Diagnosa $diagnosa)
    {
        if (auth()->check() && !auth()->user()->isAdmin() && $diagnosa->user_id !== auth()->id()) {
            abort(403);
        }
        $diagnosa->load('detailDiagnosas.gejala', 'gangguan');
        return view('riwayat.show', compact('diagnosa'));
    }

    public function exportPdf(Diagnosa $diagnosa)
    {
        if (auth()->check() && !auth()->user()->isAdmin() && $diagnosa->user_id !== auth()->id()) {
            abort(403);
        }
        $diagnosa->load('detailDiagnosas.gejala', 'gangguan');
        $pdf = Pdf::loadView('pdf.diagnosa', compact('diagnosa'));
        return $pdf->download('laporan-diagnosa-' . $diagnosa->id . '.pdf');
    }
}
