<?php
class TransactionsController {
    private $db;
    private $transactionModel;
    private $studentModel;

    public function __construct() {
        AuthController::requireAuth();
        $this->db = Database::getInstance()->getConnection();
        $this->transactionModel = new Transaction($this->db);
        $this->studentModel = new Student($this->db);
    }

    // Method untuk form setor
    public function deposit() {
        $students = $this->studentModel->allActive();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_id = $_POST['student_id'] ?? null;
            $amount = (float) ($_POST['amount'] ?? 0);
            $description = $_POST['description'] ?? '';

            if (!$student_id || $amount <= 0) {
                $error = 'Pilih siswa dan jumlah harus lebih dari 0.';
            } else {
                $this->db->beginTransaction();
                try {
                    $student = $this->studentModel->findByIdForUpdate($student_id);
                    if (!$student) throw new Exception('Siswa tidak ditemukan');

                    $balance_before = $student['balance'];
                    $balance_after = $balance_before + $amount;

                    $this->transactionModel->create([
                        'student_id'     => $student_id,
                        'type'           => 'deposit',
                        'amount'         => $amount,
                        'balance_before' => $balance_before,
                        'balance_after'  => $balance_after,
                        'description'    => $description,
                        'created_by'     => $_SESSION['user_id']
                    ]);

                    $this->studentModel->updateBalance($student_id, $balance_after);

                    $this->db->commit();
                    AuditLog::log($_SESSION['user_id'], 'DEPOSIT', 'transactions', null, null, [
                        'student_id' => $student_id,
                        'amount' => $amount,
                        'balance_after' => $balance_after
                    ]);
                    header('Location: /tabungan/transactions/history?student_id=' . $student_id);
                    exit;
                } catch (Exception $e) {
                    $this->db->rollBack();
                    $error = 'Transaksi gagal: ' . $e->getMessage();
                }
            }
        }
        require 'views/transactions/deposit.php';
    }

    // Method untuk form tarik
    public function withdraw() {
        $students = $this->studentModel->allActive();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_id = $_POST['student_id'] ?? null;
            $amount = (float) ($_POST['amount'] ?? 0);
            $description = $_POST['description'] ?? '';

            if (!$student_id || $amount <= 0) {
                $error = 'Pilih siswa dan jumlah harus lebih dari 0.';
            } else {
                $this->db->beginTransaction();
                try {
                    $student = $this->studentModel->findByIdForUpdate($student_id);
                    if (!$student) throw new Exception('Siswa tidak ditemukan');
                    if ($student['balance'] < $amount) throw new Exception('Saldo tidak mencukupi.');

                    $balance_before = $student['balance'];
                    $balance_after = $balance_before - $amount;

                    $this->transactionModel->create([
                        'student_id'     => $student_id,
                        'type'           => 'withdrawal',
                        'amount'         => $amount,
                        'balance_before' => $balance_before,
                        'balance_after'  => $balance_after,
                        'description'    => $description,
                        'created_by'     => $_SESSION['user_id']
                    ]);

                    $this->studentModel->updateBalance($student_id, $balance_after);

                    $this->db->commit();
                    AuditLog::log($_SESSION['user_id'], 'WITHDRAWAL', 'transactions', null, null, [
                        'student_id' => $student_id,
                        'amount' => $amount,
                        'balance_after' => $balance_after
                    ]);
                    header('Location: /tabungan/transactions/history?student_id=' . $student_id);
                    exit;
                } catch (Exception $e) {
                    $this->db->rollBack();
                    $error = 'Transaksi gagal: ' . $e->getMessage();
                }
            }
        }
        require 'views/transactions/withdraw.php';
    }

    // Method untuk riwayat mutasi
    public function history() {
        $student_id = $_GET['student_id'] ?? null;
        $start_date = $_GET['start_date'] ?? date('Y-m-01');
        $end_date = $_GET['end_date'] ?? date('Y-m-d');

        $student = null;
        $transactions = [];
        if ($student_id) {
            $student = $this->studentModel->findById($student_id);
            $transactions = $this->transactionModel->getByStudentAndDateRange($student_id, $start_date, $end_date);
        }

        $students = $this->studentModel->allActive();
        require 'views/transactions/history.php';
    }

    // Method untuk buku tabungan printable
    public function book() {
        $student_id = $_GET['student_id'] ?? null;
        $start_date = $_GET['start_date'] ?? date('Y-m-01');
        $end_date = $_GET['end_date'] ?? date('Y-m-d');

        if (!$student_id) {
            die('Student ID required');
        }
        $student = $this->studentModel->findById($student_id);
        if (!$student) {
            die('Siswa tidak ditemukan');
        }
        $transactions = $this->transactionModel->getByStudentAndDateRange($student_id, $start_date, $end_date);
        require 'views/transactions/book.php';
    }
}