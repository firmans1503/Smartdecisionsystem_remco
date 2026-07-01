<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
        .info { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="header">
        LAPORAN HASIL PEMERINGKATAN PEMASOK (MOORA)<br>
        PT. REMCO RUBBER INDONESIA
    </div>

    <div class="info">
        <strong>Periode:</strong> {{ $startDate ?: 'Semua' }} s/d {{ $endDate ?: 'Semua' }}<br>
        <strong>Status Filter:</strong> {{ strtoupper($status) }}<br>
        <strong>Dicetak pada:</strong> {{ date('d-m-Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Ranking</th>
                <th>Nama Pemasok</th>
                <th>Asal Daerah</th>
                <th>Tonase (C1)</th>
                <th>Frekuensi (C2)</th>
                <th>Mutu (C3)</th>
                <th>Potongan (C4)</th>
                <th>Nilai Yi (Optimization)</th>
                <th>Status Kelayakan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row['rank'] }}</td>
                <td>{{ strtoupper($row['nama']) }}</td>
                <td>{{ strtoupper($row['daerah']) }}</td>
                <td>{{ number_format($row['c1'], 3, ',', '.') }}</td>
                <td>{{ $row['c2'] }}</td>
                <td>{{ number_format($row['c3'], 2, ',', '.') }}</td>
                <td>{{ number_format($row['c4'], 2, ',', '.') }}%</td>
                <td>{{ number_format($row['yi'], 6, ',', '.') }}</td>
                <td>{{ $row['status'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
