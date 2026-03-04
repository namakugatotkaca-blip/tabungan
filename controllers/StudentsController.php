<?php
class StudentsController {
    private $db;
    private $studentModel;

    public function __construct() {
        AuthController::requireAuth();
        $this->db = Database::getInstance()->getConnection();
        $this->studentModel = new Student($this->db);
    }

    public function index() {
        $search = $_GET['search'] ?? '';
        $students = $this->studentModel->search($search);
        require 'views/students/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_id = trim($_POST['student_id'] ?? '');
            $full_name = trim($_POST['full_name'] ?? '');
            $class = trim($_POST['class'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');

            $errors = [];
            if (empty($student_id)) $errors[] = 'NIS harus diisi';
            if (empty($full_name)) $errors[] = 'Nama harus diisi';
            if (empty($class)) $errors[] = 'Kelas harus diisi';

            if (empty($errors)) {
                $data = [
                    'student_id' => $student_id,
                    'full_name'  => $full_name,
                    'class'      => $class,
                    'phone'      => $phone,
                    'address'    => $address
                ];

                try {
                    if ($this->studentModel->create($data)) {
                        header('Location: /tabungan/students');
                        exit;
                    } else {
                        $errors[] = 'Gagal menyimpan data.';
                    }
                } catch (PDOException $e) {
                    if ($e->errorInfo[1] == 1062) {
                        $errors[] = 'NIS sudah digunakan. Silakan gunakan NIS lain.';
                    } else {
                        $errors[] = 'Terjadi kesalahan database: ' . $e->getMessage();
                    }
                }
            }
        }
        require 'views/students/create.php';
    }

    public function edit($id) {
        $student = $this->studentModel->findById($id);
        if (!$student) {
            die('Siswa tidak ditemukan');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'student_id' => trim($_POST['student_id']),
                'full_name'  => trim($_POST['full_name']),
                'class'      => trim($_POST['class']),
                'phone'      => trim($_POST['phone']),
                'address'    => trim($_POST['address'])
            ];
            $errors = [];
            if (empty($data['student_id'])) $errors[] = 'NIS harus diisi';
            if (empty($data['full_name'])) $errors[] = 'Nama harus diisi';
            if (empty($data['class'])) $errors[] = 'Kelas harus diisi';

            if (empty($errors)) {
                try {
                    if ($this->studentModel->update($id, $data)) {
                        AuditLog::log($_SESSION['user_id'], 'UPDATE_STUDENT', 'students', $id, $student, $data);
                        header('Location: /tabungan/students');
                        exit;
                    } else {
                        $errors[] = 'Gagal mengupdate data.';
                    }
                } catch (PDOException $e) {
                    if ($e->errorInfo[1] == 1062) {
                        $errors[] = 'NIS sudah digunakan oleh siswa lain.';
                    } else {
                        $errors[] = 'Terjadi kesalahan database: ' . $e->getMessage();
                    }
                }
            }
        } else {
            $_POST = $student;
        }
        require 'views/students/edit.php';
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /tabungan/students');
            exit;
        }
        $student = $this->studentModel->findById($id);
        if (!$student) {
            die('Siswa tidak ditemukan');
        }
        if ($this->studentModel->softDelete($id)) {
            AuditLog::log($_SESSION['user_id'], 'DELETE_STUDENT', 'students', $id, $student, null);
        }
        header('Location: /tabungan/students');
        exit;
    }

    public function import() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excel_file'])) {
            $file = $_FILES['excel_file']['tmp_name'];
            if (!$file) {
                $error = 'Pilih file Excel terlebih dahulu.';
            } else {
                require 'vendor/autoload.php';
                try {
                    $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
                    $sheet = $spreadsheet->getActiveSheet();
                    $rows = $sheet->toArray();
                    $success = 0;
                    $errors = [];
                    foreach ($rows as $index => $row) {
                        if ($index == 0) continue;
                        if (empty($row[0]) || empty($row[1]) || empty($row[2])) {
                            $errors[] = "Baris " . ($index+1) . ": NIS, Nama, Kelas wajib diisi.";
                            continue;
                        }
                        $data = [
                            'student_id' => trim($row[0]),
                            'full_name'  => trim($row[1]),
                            'class'      => trim($row[2]),
                            'phone'      => trim($row[3] ?? ''),
                            'address'    => trim($row[4] ?? '')
                        ];
                        if ($this->studentModel->create($data)) {
                            $success++;
                        } else {
                            $errors[] = "Baris " . ($index+1) . ": Gagal menyimpan (mungkin NIS duplikat).";
                        }
                    }
                    AuditLog::log($_SESSION['user_id'], 'IMPORT_STUDENTS', 'students', null, null, ['success' => $success, 'errors' => $errors]);
                    $message = "Berhasil import $success data.";
                    if (!empty($errors)) $message .= " Dengan error: " . implode(', ', $errors);
                    header('Location: /tabungan/students?import_msg=' . urlencode($message));
                    exit;
                } catch (\Exception $e) {
                    $error = 'Gagal membaca file: ' . $e->getMessage();
                }
            }
        }
        require 'views/students/import.php';
    }

    public function searchJson() {
        AuthController::requireAuth();
        $keyword = $_GET['q'] ?? '';
        $students = $this->studentModel->search($keyword);
        $result = array_map(function($s) {
            return [
                'id' => $s['id'],
                'text' => $s['student_id'] . ' - ' . $s['full_name'] . ' (' . $s['class'] . ')'
            ];
        }, $students);
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }
}
?>