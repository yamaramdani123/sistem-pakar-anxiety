<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiagnosaRequest;
use App\Models\Diagnosa;
use App\Models\DetailDiagnosa;
use App\Models\Gejala;
use App\Models\SelfHelp;
use App\Services\CertaintyFactorService;
use App\Services\Dass42Service;

class KonsultasiController extends Controller
{
    protected CertaintyFactorService $cfService;
    protected Dass42Service $dassService;

    public function __construct(CertaintyFactorService $cfService, Dass42Service $dassService)
    {
        $this->cfService = $cfService;
        $this->dassService = $dassService;
    }

    public function index()
    {
        $gejalas = Gejala::all();
        $skala = $this->cfService->getSkalaJawaban();
        $subscaleMap = $this->dassService->getSubscaleMap();
        return view('konsultasi.index', compact('gejalas', 'skala', 'subscaleMap'));
    }

    public function proses(StoreDiagnosaRequest $request)
    {
        $data = $request->validated();

        $hasilDiagnosa = $this->cfService->prosesDiagnosa($data['jawaban']);

        if (empty($hasilDiagnosa)) {
            return back()->with('error', 'Tidak ada hasil diagnosis yang ditemukan.');
        }

        $tertinggi = $hasilDiagnosa[0];

        $gejalaIdMap = $this->cfService->getGejalaIdMap();
        $dassScores = $this->dassService->calculateSubscale($data['jawaban'], $gejalaIdMap);

        $diagnosa = Diagnosa::create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'nama_user' => $data['nama_user'],
            'usia' => $data['usia'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'hasil_gangguan' => $tertinggi['nama_gangguan'],
            'gangguan_id' => $tertinggi['gangguan_id'],
            'nilai_cf' => $tertinggi['nilai_cf'],
            'dass_depression_score' => $dassScores['depression']['score'],
            'dass_anxiety_score' => $dassScores['anxiety']['score'],
            'dass_stress_score' => $dassScores['stress']['score'],
            'dass_depression_severity' => $dassScores['depression']['severity'],
            'dass_anxiety_severity' => $dassScores['anxiety']['severity'],
            'dass_stress_severity' => $dassScores['stress']['severity'],
        ]);

        foreach ($data['jawaban'] as $gejalaId => $jawaban) {
            $cfUser = $this->cfService->getSkalaJawaban()[$jawaban] ?? 0;
            DetailDiagnosa::create([
                'diagnosa_id' => $diagnosa->id,
                'gejala_id' => $gejalaId,
                'jawaban_user' => $jawaban,
                'nilai_cf_user' => $cfUser,
                'nilai_hasil' => 0,
            ]);
        }

        $request->session()->put('hasil_diagnosa', [
            'diagnosa_id' => $diagnosa->id,
            'hasil' => $hasilDiagnosa,
            'tertinggi' => $tertinggi,
            'nama_user' => $data['nama_user'],
            'usia' => $data['usia'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'dass' => $dassScores,
        ]);

        return redirect()->route('konsultasi.hasil');
    }

    public function hasil()
    {
        $data = session('hasil_diagnosa');

        if (!$data) {
            return redirect()->route('konsultasi.index')
                ->with('error', 'Silakan lakukan konsultasi terlebih dahulu.');
        }

        $selfHelps = collect();
        if (isset($data['tertinggi']['gangguan_id']) && $data['tertinggi']['gangguan_id']) {
            $selfHelps = SelfHelp::active()
                ->whereHas('gangguans', fn($q) => $q->where('gangguan_id', $data['tertinggi']['gangguan_id']))
                ->orderBy('urutan')
                ->get();
        }

        $data['selfHelps'] = $selfHelps;

        return view('konsultasi.hasil', $data);
    }
}
