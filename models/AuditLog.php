<?php
class AuditLog {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // Ambil semua log dengan pagination
    public function getAll($limit = 50, $offset = 0) {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $stmt = $this->db->prepare("SELECT a.*, u.username, u.full_name 
           FROM audit_logs a 
           LEFT JOIN users u ON a.user_id = u.id 
           ORDER BY a.created_at DESC 
           LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Filter berdasarkan user
    public function getByUser($user_id, $limit = 50, $offset = 0) {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $stmt = $this->db->prepare("SELECT a.*, u.username, u.full_name 
           FROM audit_logs a 
           LEFT JOIN users u ON a.user_id = u.id 
           WHERE a.user_id = :user_id 
           ORDER BY a.created_at DESC 
           LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Filter berdasarkan rentang tanggal
    public function getByDateRange($start, $end, $limit = 50, $offset = 0) {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $stmt = $this->db->prepare("SELECT a.*, u.username, u.full_name 
           FROM audit_logs a 
           LEFT JOIN users u ON a.user_id = u.id 
           WHERE DATE(a.created_at) BETWEEN :start AND :end 
           ORDER BY a.created_at DESC 
           LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':start', $start);
        $stmt->bindValue(':end', $end);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Hitung total log
    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM audit_logs");
        return $stmt->fetchColumn();
    }

    // Hitung log per user
    public function countByUser($user_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM audit_logs WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn();
    }

    // Hitung log per rentang tanggal
    public function countByDateRange($start, $end) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM audit_logs WHERE DATE(created_at) BETWEEN ? AND ?");
        $stmt->execute([$start, $end]);
        return $stmt->fetchColumn();
    }

    // Method statis untuk mencatat log
    public static function log($user_id, $action, $table_name = null, $record_id = null, $old_data = null, $new_data = null) {
        $db = Database::getInstance()->getConnection();
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
        $stmt = $db->prepare("INSERT INTO audit_logs (user_id, action, table_name, record_id, old_data, new_data, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $user_id,
            $action,
            $table_name,
            $record_id,
            $old_data ? json_encode($old_data) : null,
            $new_data ? json_encode($new_data) : null,
            $ip,
            $ua
        ]);
    }
}