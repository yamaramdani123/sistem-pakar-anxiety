<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function excel(Request $request)
    {
        $query = Diagnosa::with('detailDiagnosas.gejala', 'gangguan');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }
        if ($request->filled('hasil_gangguan')) {
            $query->where('hasil_gangguan', 'like', '%' . $request->hasil_gangguan . '%');
        }

        $diagnosas = $query->latest()->get();

        $labels = ['Tidak Pernah', 'Kadang-kadang', 'Sering', 'Sangat Sering'];

        $html = '<table border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse;font-family:Arial;font-size:12px;">';
        $html .= '<thead>';
        $html .= '<tr style="background:#0B6E4F;color:#fff;">';
        $html .= '<th>No</th><th>Nama Pasien</th><th>Usia</th><th>JK</th>';
        $html .= '<th>Hasil CF</th><th>Nilai CF</th><th>Depresi Score</th><th>Depresi Severity</th>';
        $html .= '<th>Kecemasan Score</th><th>Kecemasan Severity</th>';
        $html .= '<th>Stres Score</th><th>Stres Severity</th>';
        $html .= '<th>Tanggal</th><th>Detail Gejala</th>';
        $html .= '</tr></thead><tbody>';

        foreach ($diagnosas as $index => $d) {
            $gejalaList = $d->detailDiagnosas->map(function ($detail) use ($labels) {
                $jawaban = (int)$detail->jawaban_user;
                return $detail->gejala->kode_gejala . ' - ' . $detail->gejala->nama_gejala . ' (' . ($labels[$jawaban] ?? '-') . ')';
            })->implode('; ');

            $html .= '<tr>';
            $html .= '<td>' . ($index + 1) . '</td>';
            $html .= '<td>' . htmlspecialchars($d->nama_user) . '</td>';
            $html .= '<td>' . $d->usia . '</td>';
            $html .= '<td>' . ($d->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan') . '</td>';
            $html .= '<td>' . htmlspecialchars($d->hasil_gangguan) . '</td>';
            $html .= '<td>' . number_format($d->nilai_cf * 100, 1) . '%</td>';
            $html .= '<td>' . ($d->dass_depression_score ?? '-') . '</td>';
            $html .= '<td>' . ($d->dass_depression_severity ?? '-') . '</td>';
            $html .= '<td>' . ($d->dass_anxiety_score ?? '-') . '</td>';
            $html .= '<td>' . ($d->dass_anxiety_severity ?? '-') . '</td>';
            $html .= '<td>' . ($d->dass_stress_score ?? '-') . '</td>';
            $html .= '<td>' . ($d->dass_stress_severity ?? '-') . '</td>';
            $html .= '<td>' . $d->created_at->format('d/m/Y H:i') . '</td>';
            $html .= '<td>' . htmlspecialchars($gejalaList) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        $filename = 'data-diagnosa-' . now()->format('Y-m-d-His') . '.xls';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
