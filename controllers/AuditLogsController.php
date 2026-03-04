<?php
class AuditLogsController {
    private $db;
    private $auditLogModel;

    public function __construct() {
        AuthController::requireAdmin(); // Hanya admin yang boleh lihat log
        $this->db = Database::getInstance()->getConnection();
        $this->auditLogModel = new AuditLog($this->db);
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 50;
        $offset = ($page - 1) * $limit;

        // Jika ada filter
        $user_id = $_GET['user_id'] ?? null;
        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;

        if ($user_id) {
            $logs = $this->auditLogModel->getByUser($user_id, $limit, $offset);
            $total = $this->auditLogModel->countByUser($user_id);
        } elseif ($start_date && $end_date) {
            $logs = $this->auditLogModel->getByDateRange($start_date, $end_date, $limit, $offset);
            $total = $this->auditLogModel->countByDateRange($start_date, $end_date);
        } else {
            $logs = $this->auditLogModel->getAll($limit, $offset);
            $total = $this->auditLogModel->countAll();
        }

        $totalPages = ceil($total / $limit);
        require 'views/audit_logs/index.php';
    }
}