<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    public function index()
    {
        $diagnosas = Diagnosa::withCount('detailDiagnosas')
            ->latest()
            ->paginate(10);

        return view('admin.diagnosa.index', compact('diagnosas'));
    }

    public function show(Diagnosa $diagnosa)
    {
        $diagnosa->load('detailDiagnosas.gejala');
        return view('admin.diagnosa.show', compact('diagnosa'));
    }

    public function destroy(Diagnosa $diagnosa)
    {
        $diagnosa->delete();

        return redirect()->route('admin.diagnosa.index')
            ->with('success', 'Data diagnosa berhasil dihapus.');
    }

    public function exportCsv()
    {
        $diagnosas = Diagnosa::with('detailDiagnosas.gejala')
            ->latest()
            ->get();

        return $this->generateCsv($diagnosas);
    }

    public function exportCsvFiltered(Request $request)
    {
        $query = Diagnosa::with('detailDiagnosas.gejala');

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

        return $this->generateCsv($diagnosas);
    }

    private function generateCsv($diagnosas)
    {
        $filename = 'data-diagnosa-' . now()->format('Y-m-d-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($diagnosas) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No', 'Nama Pasien', 'Usia', 'Jenis Kelamin',
                'Hasil Diagnosa', 'Nilai CF', 'Persentase',
                'Tanggal Diagnosa', 'Gejala Terpilih'
            ]);

            foreach ($diagnosas as $index => $d) {
                $gejalaList = $d->detailDiagnosas->map(function ($detail) {
                    $labels = ['Tidak Pernah', 'Kadang-kadang', 'Sering', 'Sangat Sering'];
                    $jawaban = (int)$detail->jawaban_user;
                    return $detail->gejala->kode_gejala . ' - ' . $detail->gejala->nama_gejala . ' (' . ($labels[$jawaban] ?? '-') . ')';
                })->implode('; ');

                fputcsv($file, [
                    $index + 1,
                    $d->nama_user,
                    $d->usia,
                    $d->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                    $d->hasil_gangguan,
                    $d->nilai_cf,
                    number_format($d->nilai_cf * 100, 1) . '%',
                    $d->created_at->format('d/m/Y H:i'),
                    $gejalaList,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
