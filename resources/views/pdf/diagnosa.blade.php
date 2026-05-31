<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Diagnosa</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; font-size: 12px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .info-table td:first-child { width: 150px; font-weight: bold; }
        .result-box { text-align: center; padding: 20px; background: #f8f9fa; border: 2px solid #0d6efd; border-radius: 5px; margin: 20px 0; }
        .result-box h2 { margin: 0; color: #0d6efd; }
        .result-box .persentase { font-size: 24px; font-weight: bold; color: #198754; }
        .dass-box { margin: 20px 0; padding: 15px; background: #f0f4ff; border: 1px solid #cce5ff; border-radius: 5px; }
        .dass-box h3 { margin: 0 0 10px 0; font-size: 14px; color: #333; }
        .dass-table td { padding: 6px 10px; }
        .dass-table .label { font-weight: bold; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
        .badge { display: inline-block; padding: 3px 7px; font-size: 11px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM PAKAR DIAGNOSIS ANXIETY</h1>
        <p>Laporan Hasil Diagnosis Tingkat Kecemasan dan Stres</p>
        <p>Metode Certainty Factor & DASS-42</p>
    </div>

    <table class="info-table">
        <tr><td>Nama Pasien</td><td>: {{ $diagnosa->nama_user }}</td></tr>
        <tr><td>Usia</td><td>: {{ $diagnosa->usia }} tahun</td></tr>
        <tr><td>Jenis Kelamin</td><td>: {{ $diagnosa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
        <tr><td>Tanggal Diagnosa</td><td>: {{ $diagnosa->created_at->format('d F Y H:i') }}</td></tr>
    </table>

    <div class="result-box">
        <h2>{{ $diagnosa->hasil_gangguan }}</h2>
        <p>Tingkat Keyakinan Sistem (Certainty Factor)</p>
        <div class="persentase">{{ number_format($diagnosa->nilai_cf * 100, 1) }}%</div>
    </div>

    @if($diagnosa->dass_depression_score !== null)
    <div class="dass-box">
        <h3>Skoring DASS-42</h3>
        <table class="dass-table">
            <tr>
                <td class="label">Depresi</td>
                <td>{{ $diagnosa->dass_depression_score }} / 42</td>
                <td><strong>{{ $diagnosa->dass_depression_severity }}</strong></td>
            </tr>
            <tr>
                <td class="label">Kecemasan</td>
                <td>{{ $diagnosa->dass_anxiety_score }} / 42</td>
                <td><strong>{{ $diagnosa->dass_anxiety_severity }}</strong></td>
            </tr>
            <tr>
                <td class="label">Stres</td>
                <td>{{ $diagnosa->dass_stress_score }} / 42</td>
                <td><strong>{{ $diagnosa->dass_stress_severity }}</strong></td>
            </tr>
        </table>
    </div>
    @endif

    <h3>Detail Jawaban:</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Gejala</th>
                <th>Jawaban</th>
            </tr>
        </thead>
        <tbody>
            @foreach($diagnosa->detailDiagnosas as $index => $detail)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $detail->gejala->kode_gejala }}</td>
                <td>{{ $detail->gejala->nama_gejala }}</td>
                <td>
                    @php
                        $labels = ['Tidak Pernah', 'Kadang-kadang', 'Sering', 'Sangat Sering'];
                        $jawaban = (int)$detail->jawaban_user;
                    @endphp
                    {{ $labels[$jawaban] ?? '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d F Y H:i') }} | Sistem Pakar Diagnosis Anxiety & DASS-42
    </div>
</body>
</html>
