<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 18px; margin: 0 0 8px; }
        p { margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background: #eee; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <h1>Attendance Report</h1>
    <p>Intake: {{ $intake ? $intake->year . ' - Sesi ' . $intake->sesi : '-' }}</p>
    <p>Batch: {{ $batch_name }}</p>
    <p>Total Classes: {{ $total_classes }} | Total Students: {{ $students->count() }}</p>
    <p>
        Overall: Hadir {{ $overall_hadir_percent }}% |
        Bersebab {{ $overall_bersebab_percent }}% |
        Tidak Hadir {{ $overall_tidak_hadir_percent }}%
    </p>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>No</th>
                <th class="num">Hadir</th>
                <th class="num">Bersebab</th>
                <th class="num">Tidak Hadir</th>
                <th class="num">Hadir (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->nama }}</td>
                    <td>{{ $student->no }}</td>
                    <td class="num">{{ $attendance_map[$student->id]['total_hadir'] }}</td>
                    <td class="num">{{ $attendance_map[$student->id]['total_bersebab'] }}</td>
                    <td class="num">{{ $attendance_map[$student->id]['total_tidak_hadir'] }}</td>
                    <td class="num">{{ $attendance_map[$student->id]['hadir'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
