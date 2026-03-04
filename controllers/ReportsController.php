<?php
class ReportsController {
    private $db;
    private $transactionModel;

    public function __construct() {
        AuthController::requireAuth();
        $this->db = Database::getInstance()->getConnection();
        $this->transactionModel = new Transaction($this->db);
    }

    // Halaman utama laporan (form filter)
    public function index() {
        require 'views/reports/index.php';
    }

    // Export ke PDF
    public function pdf() {
        $start_date = $_GET['start_date'] ?? date('Y-m-01');
        $end_date = $_GET['end_date'] ?? date('Y-m-d');
        $student_id = $_GET['student_id'] ?? null;

        if ($student_id) {
            $transactions = $this->transactionModel->getByStudentAndDateRange($student_id, $start_date, $end_date);
            $studentModel = new Student($this->db);
            $student = $studentModel->findById($student_id);
        } else {
            // Ambil semua transaksi dalam range
            $stmt = $this->db->prepare("SELECT t.*, s.full_name as student_name, s.student_id, u.username as created_by_name 
                FROM transactions t 
                JOIN students s ON t.student_id = s.id
                LEFT JOIN users u ON t.created_by = u.id
                WHERE DATE(t.created_at) BETWEEN ? AND ?
                ORDER BY t.created_at DESC");
            $stmt->execute([$start_date, $end_date]);
            $transactions = $stmt->fetchAll();
            $student = null;
        }

        $html = $this->renderPDFHtml($transactions, $student, $start_date, $end_date);

        require 'vendor/autoload.php';
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("laporan_transaksi.pdf", array("Attachment" => true));
        exit;
    }

    // Export ke Excel
    public function excel() {
        $start_date = $_GET['start_date'] ?? date('Y-m-01');
        $end_date = $_GET['end_date'] ?? date('Y-m-d');
        $student_id = $_GET['student_id'] ?? null;

        if ($student_id) {
            $transactions = $this->transactionModel->getByStudentAndDateRange($student_id, $start_date, $end_date);
            $studentModel = new Student($this->db);
            $student = $studentModel->findById($student_id);
        } else {
            $stmt = $this->db->prepare("SELECT t.*, s.full_name as student_name, s.student_id, u.username as created_by_name 
                FROM transactions t 
                JOIN students s ON t.student_id = s.id
                LEFT JOIN users u ON t.created_by = u.id
                WHERE DATE(t.created_at) BETWEEN ? AND ?
                ORDER BY t.created_at DESC");
            $stmt->execute([$start_date, $end_date]);
            $transactions = $stmt->fetchAll();
            $student = null;
        }

        require 'vendor/autoload.php';
        $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'Laporan Transaksi Tabunganku');
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->setCellValue('A2', 'Periode: ' . date('d/m/Y', strtotime($start_date)) . ' - ' . date('d/m/Y', strtotime($end_date)));
        $sheet->mergeCells('A2:H2');
        if ($student) {
            $sheet->setCellValue('A3', 'Siswa: ' . $student['student_id'] . ' - ' . $student['full_name'] . ' (' . $student['class'] . ')');
            $sheet->mergeCells('A3:H3');
            $startRow = 4;
        } else {
            $startRow = 3;
        }

        // Header kolom
        $headers = ['Tanggal', 'NIS', 'Nama Siswa', 'Jenis', 'Jumlah', 'Saldo Sebelum', 'Saldo Sesudah', 'Petugas'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . ($startRow+1), $header);
            $col++;
        }

        // Data
        $row = $startRow + 2;
        foreach ($transactions as $t) {
            $sheet->setCellValue('A' . $row, date('d-m-Y H:i', strtotime($t['created_at'])));
            $sheet->setCellValue('B' . $row, $t['student_id'] ?? $student['student_id']);
            $sheet->setCellValue('C' . $row, $t['student_name'] ?? $student['full_name']);
            $sheet->setCellValue('D' . $row, $t['type'] == 'deposit' ? 'Setor' : 'Tarik');
            $sheet->setCellValue('E' . $row, $t['amount']);
            $sheet->setCellValue('F' . $row, $t['balance_before']);
            $sheet->setCellValue('G' . $row, $t['balance_after']);
            $sheet->setCellValue('H' . $row, $t['created_by_name'] ?? '-');
            $row++;
        }

        // Format angka
        $sheet->getStyle('E' . ($startRow+2) . ':G' . ($row-1))->getNumberFormat()->setFormatCode('#,##0');

        // Download
        $writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="laporan_transaksi.xlsx"');
        $writer->save('php://output');
        exit;
    }

    private function renderPDFHtml($transactions, $student, $start_date, $end_date) {
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan Transaksi</title>
            <style>
                body { font-family: Arial, sans-serif; font-size: 10pt; }
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #000; padding: 4px; text-align: left; }
                th { background-color: #f2f2f2; }
                .header { margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Laporan Transaksi Tabunganku</h2>
                <p>Periode: <?= date('d/m/Y', strtotime($start_date)) ?> - <?= date('d/m/Y', strtotime($end_date)) ?></p>
                <?php if ($student): ?>
                    <p>Siswa: <?= htmlspecialchars($student['student_id']) ?> - <?= htmlspecialchars($student['full_name']) ?> (<?= htmlspecialchars($student['class']) ?>)</p>
                <?php endif; ?>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <?php if (!$student): ?><th>NIS</th><th>Nama Siswa</th><?php endif; ?>
                        <th>Jenis</th>
                        <th>Jumlah (Rp)</th>
                        <th>Saldo Sebelum</th>
                        <th>Saldo Sesudah</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td><?= date('d-m-Y H:i', strtotime($t['created_at'])) ?></td>
                            <?php if (!$student): ?>
                                <td><?= htmlspecialchars($t['student_id'] ?? '') ?></td>
                                <td><?= htmlspecialchars($t['student_name'] ?? '') ?></td>
                            <?php endif; ?>
                            <td><?= $t['type'] == 'deposit' ? 'Setor' : 'Tarik' ?></td>
                            <td style="text-align:right;"><?= number_format($t['amount'],0,',','.') ?></td>
                            <td style="text-align:right;"><?= number_format($t['balance_before'],0,',','.') ?></td>
                            <td style="text-align:right;"><?= number_format($t['balance_after'],0,',','.') ?></td>
                            <td><?= htmlspecialchars($t['created_by_name'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
}