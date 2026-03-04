<?php
class BackupController {
    public function __construct() {
        AuthController::requireAdmin(); // hanya admin
    }

    public function index() {
        require 'views/backup/index.php';
    }

    public function backup() {
        try {
            $dump = new \Ifsnop\Mysqldump\Mysqldump('mysql:host=localhost;dbname=tabunganku', 'root', '');
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $filepath = __DIR__ . '/../backups/' . $filename;
            // Pastikan folder backups ada dan writable
            if (!is_dir(__DIR__ . '/../backups')) {
                mkdir(__DIR__ . '/../backups', 0777, true);
            }
            $dump->start($filepath);
            AuditLog::log($_SESSION['user_id'], 'BACKUP', 'database', null, null, ['file' => $filename]);
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            readfile($filepath);
            exit;
        } catch (\Exception $e) {
            die('Backup gagal: ' . $e->getMessage());
        }
    }

    public function restore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['sql_file'])) {
            $file = $_FILES['sql_file']['tmp_name'];
            if (!$file) {
                $error = 'Pilih file SQL.';
            } else {
                // Baca file dan jalankan query
                $sql = file_get_contents($file);
                $db = Database::getInstance()->getConnection();
                try {
                    $db->exec($sql);
                    AuditLog::log($_SESSION['user_id'], 'RESTORE', 'database', null, null, ['file' => $_FILES['sql_file']['name']]);
                    $success = 'Restore berhasil.';
                } catch (PDOException $e) {
                    $error = 'Restore gagal: ' . $e->getMessage();
                }
            }
        }
        require 'views/backup/index.php';
    }
}