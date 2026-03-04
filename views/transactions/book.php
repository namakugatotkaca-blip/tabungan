<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tabungan - <?= htmlspecialchars($student['full_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; font-size: 12px; }
        .table th, .table td { padding: 0.5rem; }
        @media print {
            .btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-3">
        <div class="d-flex justify-content-between align-items-center">
            <h4>Buku Tabungan Siswa</h4>
            <button class="btn btn-sm btn-primary" onclick="window.print()">Print</button>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <p><strong>Nama:</strong> <?= htmlspecialchars($student['full_name']) ?></p>
                <p><strong>NIS:</strong> <?= htmlspecialchars($student['student_id']) ?></p>
                <p><strong>Kelas:</strong> <?= htmlspecialchars($student['class']) ?></p>
            </div>
            <div class="col-md-6 text-end">
                <p><strong>Periode:</strong> <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?></p>
            </div>
        </div>
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Setor (Rp)</th>
                    <th>Tarik (Rp)</th>
                    <th>Saldo (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $saldo = 0;
                    foreach ($transactions as $t): 
                    $saldo = $t['balance_after'];
                ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($t['created_at'])) ?></td>
                    <td><?= htmlspecialchars($t['description'] ?? '-') ?></td>
                    <td class="text-end"><?= $t['type']=='deposit' ? number_format($t['amount'],0,',','.') : '-' ?></td>
                    <td class="text-end"><?= $t['type']=='withdrawal' ? number_format($t['amount'],0,',','.') : '-' ?></td>
                    <td class="text-end"><?= number_format($saldo,0,',','.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Saldo Akhir</th>
                    <th class="text-end"><?= number_format($saldo,0,',','.') ?></th>
                </tr>
            </tfoot>
        </table>
        <p class="text-muted">Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
    </div>
</body>
</html>