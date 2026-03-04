<?php
class UsersController {
    private $db;
    private $userModel;

    public function __construct() {
        AuthController::requireAdmin(); // Hanya admin yang boleh akses
        $this->db = Database::getInstance()->getConnection();
        $this->userModel = new User($this->db);
    }

    // Menampilkan daftar pengguna
    public function index() {
        $users = $this->userModel->all();
        require 'views/users/index.php';
    }

    // Form tambah pengguna
    public function create() {
        // Ambil daftar roles dari tabel roles
        $stmt = $this->db->query("SELECT * FROM roles");
        $roles = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => $_POST['username'],
                'password' => $_POST['password'],
                'full_name' => $_POST['full_name'],
                'role_id' => $_POST['role_id']
            ];
            if (empty($data['username']) || empty($data['password']) || empty($data['full_name']) || empty($data['role_id'])) {
                $error = 'Semua field harus diisi.';
            } else {
                if ($this->userModel->create($data)) {
                    AuditLog::log($_SESSION['user_id'], 'CREATE_USER', 'users', null, null, $data);
                    header('Location: /tabungan/users');
                    exit;
                } else {
                    $error = 'Gagal membuat user. Mungkin username sudah ada.';
                }
            }
        }
        require 'views/users/create.php';
    }

    // Form edit pengguna
    public function edit($id) {
        $user = $this->userModel->findById($id);
        if (!$user) die('User tidak ditemukan');

        $stmt = $this->db->query("SELECT * FROM roles");
        $roles = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => $_POST['username'],
                'full_name' => $_POST['full_name'],
                'role_id' => $_POST['role_id'],
                'password' => $_POST['password'] // optional
            ];
            if (empty($data['username']) || empty($data['full_name']) || empty($data['role_id'])) {
                $error = 'Username, Nama, dan Role harus diisi.';
            } else {
                if ($this->userModel->update($id, $data)) {
                    AuditLog::log($_SESSION['user_id'], 'UPDATE_USER', 'users', $id, $user, $data);
                    header('Location: /tabungan/users');
                    exit;
                } else {
                    $error = 'Gagal mengupdate user.';
                }
            }
        }
        require 'views/users/edit.php';
    }

    // Hapus pengguna
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /tabungan/users');
            exit;
        }
        $user = $this->userModel->findById($id);
        if (!$user) die('User tidak ditemukan');
        if ($id == $_SESSION['user_id']) {
            die('Tidak dapat menghapus akun sendiri.');
        }
        if ($this->userModel->delete($id)) {
            AuditLog::log($_SESSION['user_id'], 'DELETE_USER', 'users', $id, $user, null);
        }
        header('Location: /tabungan/users');
        exit;
    }    
}