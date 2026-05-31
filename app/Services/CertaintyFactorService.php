<?php

namespace App\Services;

use App\Models\BasisPengetahuan;
use App\Models\Gangguan;

class CertaintyFactorService
{
    private array $skalaJawaban = [
        0 => 0,
        1 => 0.4,
        2 => 0.7,
        3 => 1,
    ];

    public function getSkalaJawaban(): array
    {
        return $this->skalaJawaban;
    }

    public function hitungCF(float $cfUser, float $cfPakar): float
    {
        return $cfUser * $cfPakar;
    }

    public function kombinasiCF(array $nilaiCF): float
    {
        if (empty($nilaiCF)) {
            return 0;
        }

        $cfCombine = $nilaiCF[0];

        for ($i = 1; $i < count($nilaiCF); $i++) {
            $cfCombine = $cfCombine + $nilaiCF[$i] * (1 - $cfCombine);
        }

        return round($cfCombine, 4);
    }

    public function prosesDiagnosa(array $jawaban): array
    {
        $gangguan = Gangguan::with('basisPengetahuans.gejala')->get();
        $hasil = [];

        foreach ($gangguan as $g) {
            $nilaiCF = [];

            foreach ($g->basisPengetahuans as $bp) {
                $gejalaId = $bp->gejala_id;

                if (isset($jawaban[$gejalaId])) {
                    $cfUser = $this->skalaJawaban[$jawaban[$gejalaId]] ?? 0;
                    $cfPakar = $bp->nilai_cf_pakar;
                    $nilaiCF[] = $this->hitungCF($cfUser, $cfPakar);
                }
            }

            if (!empty($nilaiCF)) {
                $cfKombinasi = $this->kombinasiCF($nilaiCF);
                $persentase = $cfKombinasi * 100;

                $tingkat = $this->getTingkatGangguan($persentase);

                $hasil[] = [
                    'gangguan_id' => $g->id,
                    'kode_gangguan' => $g->kode_gangguan,
                    'nama_gangguan' => $g->nama_gangguan,
                    'deskripsi' => $g->deskripsi,
                    'solusi' => $g->solusi,
                    'nilai_cf' => $cfKombinasi,
                    'persentase' => round($persentase, 2),
                    'tingkat' => $tingkat,
                ];
            }
        }

        usort($hasil, function ($a, $b) {
            return $b['nilai_cf'] <=> $a['nilai_cf'];
        });

        return $hasil;
    }

    public function getGejalaIdMap(): array
    {
        return \App\Models\Gejala::pluck('id', 'kode_gejala')->toArray();
    }

    public function getTingkatGangguan(float $persentase): string
    {
        if ($persentase >= 70) {
            return 'Berat';
        } elseif ($persentase >= 40) {
            return 'Sedang';
        } else {
            return 'Ringan';
        }
    }
}
