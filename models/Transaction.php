<?php
class Transaction {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

// Tambah transaksi baru
    public function create($data) {
        $sql = "INSERT INTO transactions (student_id, type, amount, balance_before, balance_after, description, created_by)
        VALUES (:student_id, :type, :amount, :balance_before, :balance_after, :description, :created_by)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':student_id'      => $data['student_id'],
            ':type'            => $data['type'],
            ':amount'          => $data['amount'],
            ':balance_before'  => $data['balance_before'],
            ':balance_after'   => $data['balance_after'],
            ':description'     => $data['description'] ?? null,
            ':created_by'      => $data['created_by']
        ]);
    }

// Ambil transaksi berdasarkan siswa dan rentang tanggal
    public function getByStudentAndDateRange($student_id, $start, $end) {
        $sql = "SELECT t.*, u.username as created_by_name 
        FROM transactions t 
        LEFT JOIN users u ON t.created_by = u.id 
        WHERE t.student_id = ? AND DATE(t.created_at) BETWEEN ? AND ? 
        ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$student_id, $start, $end]);
        return $stmt->fetchAll();
    }

// Total setor atau tarik bulan ini
    public function sumByTypeThisMonth($type) {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(amount), 0) FROM transactions WHERE type = ? AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())");
        $stmt->execute([$type]);
        return $stmt->fetchColumn();
    }

// Data harian untuk grafik (7 hari terakhir)
    public function getDailyTotalsForLastDays($days = 7) {
// Hitung tanggal mulai (hari ini - ($days-1) hari)
        $startDate = date('Y-m-d', strtotime("-" . ($days - 1) . " days"));
$endDate = date('Y-m-d'); // hari ini

// Buat array dengan semua tanggal dalam rentang, nilai default 0
$dates = [];
$current = strtotime($startDate);
$end = strtotime($endDate);
while ($current <= $end) {
    $tgl = date('Y-m-d', $current);
    $dates[$tgl] = ['deposit' => 0, 'withdrawal' => 0];
    $current = strtotime('+1 day', $current);
}

// Query data transaksi dalam rentang tanggal
$sql = "SELECT DATE(created_at) as tgl, 
SUM(CASE WHEN type = 'deposit' THEN amount ELSE 0 END) as deposit,
SUM(CASE WHEN type = 'withdrawal' THEN amount ELSE 0 END) as withdrawal
FROM transactions 
WHERE DATE(created_at) BETWEEN ? AND ?
GROUP BY DATE(created_at)
ORDER BY tgl";
$stmt = $this->db->prepare($sql);
$stmt->execute([$startDate, $endDate]);

while ($row = $stmt->fetch()) {
    if (isset($dates[$row['tgl']])) {
        $dates[$row['tgl']]['deposit'] = (float)$row['deposit'];
        $dates[$row['tgl']]['withdrawal'] = (float)$row['withdrawal'];
    }
}

return $dates;
}

/**
 * Mendapatkan statistik transaksi harian
 * @param string $date Tanggal dalam format Y-m-d (default hari ini)
 * @return array Associative array dengan keys: student_count, total_deposit, total_withdrawal
 */
public function getDailyStats($date = null) {
    if (!$date) {
        $date = date('Y-m-d');
    }
    $sql = "SELECT 
    COUNT(DISTINCT student_id) as student_count,
    COALESCE(SUM(CASE WHEN type = 'deposit' THEN amount ELSE 0 END), 0) as total_deposit,
    COALESCE(SUM(CASE WHEN type = 'withdrawal' THEN amount ELSE 0 END), 0) as total_withdrawal
    FROM transactions 
    WHERE DATE(created_at) = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$date]);
    $result = $stmt->fetch();
    
    return [
        'student_count' => $result['student_count'] ?? 0,
        'total_deposit' => $result['total_deposit'] ?? 0,
        'total_withdrawal' => $result['total_withdrawal'] ?? 0
    ];
}


}