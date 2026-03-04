<?php $title = 'Laporan Transaksi'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Laporan Transaksi</h1>
            </div>

            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <form method="GET" action="/tabungan/reports/pdf" target="_blank" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" name="start_date" class="form-control" value="<?= date('Y-m-01') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" name="end_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Filter Siswa (opsional)</label>
                            <?php
                            // Ambil daftar siswa untuk dropdown
                            $studentModel = new Student(Database::getInstance()->getConnection());
                            $students = $studentModel->allActive();
                            ?>
                            <select name="student_id" class="form-select">
                                <option value="">-- Semua Siswa --</option>
                                <?php foreach ($students as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['student_id'] . ' - ' . $s['full_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-file-pdf"></i> PDF</button>
                        </div>
                    </form>
                    <hr>
                    <form method="GET" action="/tabungan/reports/excel" target="_blank" class="row g-3">
                        <div class="col-md-3">
                            <input type="date" name="start_date" class="form-control" value="<?= date('Y-m-01') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="end_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <select name="student_id" class="form-select">
                                <option value="">-- Semua Siswa --</option>
                                <?php foreach ($students as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['student_id'] . ' - ' . $s['full_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success w-100"><i class="bi bi-file-excel"></i> Excel</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require 'views/layouts/footer.php'; ?>