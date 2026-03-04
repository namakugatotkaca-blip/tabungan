<?php
class User {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }


    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function all() {
        $stmt = $this->db->query("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (username, password, full_name, role_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$data['username'], $hash, $data['full_name'], $data['role_id']]);
    }

    public function update($id, $data) {
        if (!empty($data['password'])) {
            $hash = password_hash($data['password'], PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE users SET username = ?, password = ?, full_name = ?, role_id = ? WHERE id = ?");
            return $stmt->execute([$data['username'], $hash, $data['full_name'], $data['role_id'], $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE users SET username = ?, full_name = ?, role_id = ? WHERE id = ?");
            return $stmt->execute([$data['username'], $data['full_name'], $data['role_id'], $id]);
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateLastLogin($user_id) {
        $stmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        return $stmt->execute([$user_id]);
    }
}