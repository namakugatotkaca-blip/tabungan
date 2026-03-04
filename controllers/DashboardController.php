<?php
class DashboardController {
    private $db;
    private $studentModel;
    private $transactionModel;

    public function __construct() {
        AuthController::requireAuth();
        $this->db = Database::getInstance()->getConnection();
        $this->studentModel = new Student($this->db);
        $this->transactionModel = new Transaction($this->db);
    }

    public function index() {
        $totalStudents = $this->studentModel->countActive();
        $totalBalance = $this->studentModel->sumBalance();
        $depositsThisMonth = $this->transactionModel->sumByTypeThisMonth('deposit');
        $withdrawalsThisMonth = $this->transactionModel->sumByTypeThisMonth('withdrawal');

        // Data untuk chart 7 hari terakhir
        $chartData = $this->transactionModel->getDailyTotalsForLastDays(7);
        $dates = array_keys($chartData);
        $depositData = array_column($chartData, 'deposit');
        $withdrawalData = array_column($chartData, 'withdrawal');

        // Statistik harian
        $dailyStats = $this->transactionModel->getDailyStats();
        $dailyStudents = $dailyStats['student_count'];
        $dailyDeposit = $dailyStats['total_deposit'];
        $dailyWithdrawal = $dailyStats['total_withdrawal'];
        $dailyNet = $dailyDeposit - $dailyWithdrawal;

        require 'views/dashboard/index.php';
    }
}