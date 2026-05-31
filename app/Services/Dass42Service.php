<?php

namespace App\Services;

class Dass42Service
{
    private array $subscaleMap = [
        'depression' => [3, 5, 10, 13, 16, 17, 21, 24, 26, 31, 34, 37, 38, 42],
        'anxiety'    => [2, 4, 7, 9, 15, 19, 20, 23, 25, 28, 30, 36, 40, 41],
        'stress'     => [1, 6, 8, 11, 12, 14, 18, 22, 27, 29, 32, 33, 35, 39],
    ];

    private array $severityThresholds = [
        'depression' => [
            'Normal'           => [0, 9],
            'Ringan'           => [10, 13],
            'Sedang'           => [14, 20],
            'Berat'            => [21, 27],
            'Sangat Berat'     => [28, 999],
        ],
        'anxiety' => [
            'Normal'           => [0, 7],
            'Ringan'           => [8, 9],
            'Sedang'           => [10, 14],
            'Berat'            => [15, 19],
            'Sangat Berat'     => [20, 999],
        ],
        'stress' => [
            'Normal'           => [0, 14],
            'Ringan'           => [15, 18],
            'Sedang'           => [19, 25],
            'Berat'            => [26, 33],
            'Sangat Berat'     => [34, 999],
        ],
    ];

    public function getSubscaleMap(): array
    {
        return $this->subscaleMap;
    }

    public function getGejalaIdForItem(int $itemNumber, array $gejalaIds): ?int
    {
        $kode = 'G' . str_pad((string)$itemNumber, 2, '0', STR_PAD_LEFT);
        return $gejalaIds[$kode] ?? null;
    }

    public function calculateSubscale(array $jawaban, array $gejalaIdMap): array
    {
        $scores = [];
        foreach ($this->subscaleMap as $subscale => $items) {
            $total = 0;
            $count = 0;
            foreach ($items as $itemNumber) {
                $kode = 'G' . str_pad((string)$itemNumber, 2, '0', STR_PAD_LEFT);
                $gejalaId = $gejalaIdMap[$kode] ?? null;
                if ($gejalaId && isset($jawaban[$gejalaId])) {
                    $total += (int)$jawaban[$gejalaId];
                    $count++;
                }
            }
            $scores[$subscale] = [
                'score' => $total,
                'items_answered' => $count,
                'severity' => $this->getSeverity($subscale, $total),
            ];
        }
        return $scores;
    }

    public function getSeverity(string $subscale, int $score): string
    {
        $thresholds = $this->severityThresholds[$subscale] ?? [];
        foreach ($thresholds as $label => [$min, $max]) {
            if ($score >= $min && $score <= $max) {
                return $label;
            }
        }
        return 'Tidak Diketahui';
    }
}
