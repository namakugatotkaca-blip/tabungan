<?php
class Student {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // Hitung jumlah siswa aktif
    public function countActive() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM students WHERE is_active = 1");
        return $stmt->fetchColumn();
    }

    // Total saldo seluruh siswa aktif
    public function sumBalance() {
        $stmt = $this->db->query("SELECT COALESCE(SUM(balance), 0) FROM students WHERE is_active = 1");
        return $stmt->fetchColumn();
    }

    // Ambil semua siswa aktif (untuk dropdown)
    public function allActive() {
        $stmt = $this->db->query("SELECT id, student_id, full_name, class, balance FROM students WHERE is_active = 1 ORDER BY full_name");
        return $stmt->fetchAll();
    }

    // Cari siswa berdasarkan keyword (NIS, nama, kelas)
    public function search($keyword) {
        $sql = "SELECT * FROM students WHERE is_active = 1 AND (student_id LIKE :kw OR full_name LIKE :kw OR class LIKE :kw) ORDER BY full_name";
        $stmt = $this->db->prepare($sql);
        $kw = "%$keyword%";
        $stmt->execute(['kw' => $kw]);
        return $stmt->fetchAll();
    }

    // Cari siswa berdasarkan ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Cari siswa dengan lock FOR UPDATE (untuk transaksi)
    public function findByIdForUpdate($id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ? FOR UPDATE");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Tambah siswa baru
    public function create($data) {
        $sql = "INSERT INTO students (student_id, full_name, class, phone, address, balance, is_active) 
        VALUES (:student_id, :full_name, :class, :phone, :address, 0, 1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':student_id' => $data['student_id'],
            ':full_name'  => $data['full_name'],
            ':class'      => $data['class'],
            ':phone'      => $data['phone'] ?? null,
            ':address'    => $data['address'] ?? null
        ]);
    }

    // Update data siswa
    public function update($id, $data) {
        $sql = "UPDATE students SET student_id = :student_id, full_name = :full_name, class = :class, phone = :phone, address = :address WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':student_id' => $data['student_id'],
            ':full_name'  => $data['full_name'],
            ':class'      => $data['class'],
            ':phone'      => $data['phone'] ?? null,
            ':address'    => $data['address'] ?? null,
            ':id'         => $id
        ]);
    }

    // Soft delete (nonaktifkan)
    public function softDelete($id) {
        $stmt = $this->db->prepare("UPDATE students SET is_active = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Update saldo siswa
    public function updateBalance($id, $newBalance) {
        $stmt = $this->db->prepare("UPDATE students SET balance = ? WHERE id = ?");
        return $stmt->execute([$newBalance, $id]);
    }
}