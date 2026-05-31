<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Semua Diagnosa</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 15px; }
        .header p { margin: 3px 0; font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 4px 6px; text-align: left; border: 1px solid #ddd; font-size: 9px; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .footer { text-align: center; margin-top: 20px; font-size: 8px; color: #999; border-top: 1px solid #ddd; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM PAKAR DIAGNOSIS ANXIETY & DASS-42</h1>
        <p>Laporan Semua Hasil Diagnosis</p>
        <p>Metode Certainty Factor & DASS-42</p>
    </div>

    <p><strong>Total Diagnosa:</strong> {{ $diagnosas->count() }}</p>
    <p><strong>Periode:</strong> {{ $diagnosas->min('created_at') ? $diagnosas->min('created_at')->format('d/m/Y') : '-' }} - {{ $diagnosas->max('created_at') ? $diagnosas->max('created_at')->format('d/m/Y') : '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Usia</th>
                <th>JK</th>
                <th>Hasil CF</th>
                <th>CF %</th>
                <th>Depresi</th>
                <th>Dep Sev</th>
                <th>Anxiety</th>
                <th>Anx Sev</th>
                <th>Stres</th>
                <th>Str Sev</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($diagnosas as $index => $d)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $d->nama_user }}</td>
                <td>{{ $d->usia }}</td>
                <td>{{ $d->jenis_kelamin }}</td>
                <td>{{ $d->hasil_gangguan }}</td>
                <td>{{ number_format($d->nilai_cf * 100, 1) }}%</td>
                <td>{{ $d->dass_depression_score ?? '-' }}</td>
                <td>{{ $d->dass_depression_severity ?? '-' }}</td>
                <td>{{ $d->dass_anxiety_score ?? '-' }}</td>
                <td>{{ $d->dass_anxiety_severity ?? '-' }}</td>
                <td>{{ $d->dass_stress_score ?? '-' }}</td>
                <td>{{ $d->dass_stress_severity ?? '-' }}</td>
                <td>{{ $d->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d F Y H:i') }} | Sistem Pakar Diagnosis Anxiety & DASS-42
    </div>
</body>
</html>
