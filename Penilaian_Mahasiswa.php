<?php
$daftar_mahasiswa = [
    ["nama" => "Jayden", "nim" => "231019", "tugas" => 90, "uts" => 80, "uas" => 85],
    ["nama" => "Frank", "nim" => "237465", "tugas" =>80, "uts" => 70, "uas" => 70],
    ["nama" => "Justin", "nim" => "238975", "tugas" => 95, "uts" => 88, "uas" => 92]
];

function hitungNilaiAkhir($tugas, $uts, $uas) {
    return ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
}

function tentukanGrade($nilai) {
    if ($nilai >= 85) return "A";
    elseif ($nilai >= 75) return "B";
    elseif ($nilai >= 60) return "C";
    elseif ($nilai >= 50) return "D";
    else return "E";
}

function tentukanStatus($nilai) {
    return ($nilai >= 60) ? "Lulus" : "Gagal";
}

$total_nilai_kelas = 0;
$nilai_tertinggi = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Nilai Mahasiswa</title>
    <style>
        :root {
            --primary: #4f46e5;
            --success: #22c55e;
            --danger: #ef4444;
            --bg: #f8fafc;
            --text: #1e293b;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 24px;
            font-weight: 700;
            text-align: center;
            color: var(--primary);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 30px;
        }

        th {
            background-color: #f1f5f9;
            padding: 12px 15px;
            text-align: left;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        tr:last-child td { border-bottom: none; }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .lulus { background: #dcfce7; color: #166534; }
        .gagal { background: #fee2e2; color: #991b1b; }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .card small { color: #64748b; font-size: 0.8rem; }
        .card h3 { margin: 5px 0 0; font-size: 1.5rem; color: var(--primary); }
    </style>
</head>
<body>

<div class="container">
    <h2>Sistem Nilai Mahasiswa</h2>

    <table>
        <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>NIM</th>
                <th>Nilai</th>
                <th>Grade</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            foreach ($daftar_mahasiswa as $mhs) : 
                $nilai_akhir = hitungNilaiAkhir($mhs['tugas'], $mhs['uts'], $mhs['uas']);
                $grade = tentukanGrade($nilai_akhir);
                $status = tentukanStatus($nilai_akhir);

                $total_nilai_kelas += $nilai_akhir;
                if ($nilai_akhir > $nilai_tertinggi) $nilai_tertinggi = $nilai_akhir;
            ?>
            <tr>
                <td><strong><?= $mhs['nama']; ?></strong></td>
                <td style="color: #64748b;"><?= $mhs['nim']; ?></td>
                <td><?= $nilai_akhir; ?></td>
                <td><span style="font-weight: bold;"><?= $grade; ?></span></td>
                <td>
                    <span class="badge <?= ($status == 'Lulus') ? 'lulus' : 'gagal'; ?>">
                        <?= $status; ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php $rata_rata = $total_nilai_kelas / count($daftar_mahasiswa); ?>

    <div class="stats-grid">
        <div class="card">
            <small>Rata-rata Kelas</small>
            <h3><?= number_format($rata_rata, 1); ?></h3>
        </div>
        <div class="card">
            <small>Nilai Tertinggi</small>
            <h3><?= $nilai_tertinggi; ?></h3>
        </div>
    </div>
</div>

</body>
</html>