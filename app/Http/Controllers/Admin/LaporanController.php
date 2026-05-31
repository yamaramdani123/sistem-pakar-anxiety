<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $diagnosas = Diagnosa::withCount('detailDiagnosas')
            ->latest()
            ->paginate(10);

        return view('admin.laporan.index', compact('diagnosas'));
    }

    public function exportPdf(Diagnosa $diagnosa)
    {
        $diagnosa->load('detailDiagnosas.gejala');

        $pdf = Pdf::loadView('pdf.diagnosa', compact('diagnosa'));

        return $pdf->download('laporan-diagnosa-' . $diagnosa->id . '.pdf');
    }

    public function exportAllPdf()
    {
        $diagnosas = Diagnosa::with('detailDiagnosas.gejala')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('pdf.semua-diagnosa', compact('diagnosas'));

        return $pdf->download('laporan-semua-diagnosa.pdf');
    }
}
