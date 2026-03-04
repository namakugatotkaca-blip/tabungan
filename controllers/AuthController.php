<?php
class AuthController {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /tabungan/');
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $db = Database::getInstance()->getConnection();
            $userModel = new User($db);
            $user = $userModel->findByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role_name'] ?? 'operator';
                // Update last login
                $userModel->updateLastLogin($user['id']);
                header('Location: /tabungan/');
                exit;
            } else {
                $error = "Username atau password salah";
            }
        }

        require 'views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /tabungan/auth/login');
        exit;
    }

    public static function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /tabungan/auth/login');
            exit;
        }
    }

    public static function requireAdmin() {
        self::requireAuth();
        if ($_SESSION['role'] !== 'admin') {
            die('Access denied');
        }
    }
}