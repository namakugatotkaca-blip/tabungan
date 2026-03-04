<?php $title = 'Mutasi Tabungan'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Mutasi Tabungan</h1>
            </div>

            <!-- Filter Form -->
            <div class="card rounded-4 shadow mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Pilih Siswa</label>
                            <input type="text" class="form-control" id="student-search" placeholder="Ketik nama atau NIS..." autocomplete="off"
                            value="<?= isset($student) ? htmlspecialchars($student['student_id'] . ' - ' . $student['full_name'] . ' (' . $student['class'] . ')') : '' ?>">
                            <input type="hidden" name="student_id" id="student-id" value="<?= htmlspecialchars($_GET['student_id'] ?? '') ?>">
                            <div id="student-results" class="list-group" style="position: absolute; z-index: 1000; width: 100%; display: none;"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($_GET['start_date'] ?? date('Y-m-01')) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($_GET['end_date'] ?? date('Y-m-d')) ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if (!empty($student_id) && isset($student)): ?>
            <div class="alert alert-info">
                Menampilkan mutasi <strong><?= htmlspecialchars($student['full_name']) ?></strong> (NIS: <?= htmlspecialchars($student['student_id']) ?>) 
                periode <?= date('d-m-Y', strtotime($start_date)) ?> s/d <?= date('d-m-Y', strtotime($end_date)) ?>
            </div>

            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Saldo Awal</th>
                                <th>Saldo Akhir</th>
                                <th>Keterangan</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($transactions)): ?>
                                <tr><td colspan="7" class="text-center">Tidak ada transaksi</td></tr>
                            <?php else: ?>
                                <?php foreach ($transactions as $t): ?>
                                    <tr>
                                        <td><?= date('d-m-Y H:i', strtotime($t['created_at'])) ?></td>
                                        <td>
                                            <?php if ($t['type'] == 'deposit'): ?>
                                                <span class="badge bg-success">Setor</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Tarik</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>Rp <?= number_format($t['amount'],0,',','.') ?></td>
                                        <td>Rp <?= number_format($t['balance_before'],0,',','.') ?></td>
                                        <td>Rp <?= number_format($t['balance_after'],0,',','.') ?></td>
                                        <td><?= htmlspecialchars($t['description'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($t['created_by_name'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <a href="/tabungan/transactions/book?student_id=<?= $student_id ?>&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                        <i class="bi bi-printer"></i> Cetak Buku Tabungan
                    </a>
                </div>
            </div>
        <?php elseif (empty($student_id)): ?>
            <div class="alert alert-warning">Pilih siswa untuk melihat mutasi.</div>
        <?php endif; ?>
    </main>
</div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('student-search');
        const studentId = document.getElementById('student-id');
        const resultsDiv = document.getElementById('student-results');
        let timeout = null;

        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value.trim();
            if (query.length < 2) {
                resultsDiv.style.display = 'none';
                return;
            }
            timeout = setTimeout(function() {
                fetch('/tabungan/students/searchJson?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    resultsDiv.innerHTML = '';
                    if (data.length === 0) {
                        resultsDiv.style.display = 'none';
                        return;
                    }
                    data.forEach(item => {
                        const a = document.createElement('a');
                        a.href = '#';
                        a.className = 'list-group-item list-group-item-action';
                        a.textContent = item.text;
                        a.dataset.id = item.id;
                        a.dataset.text = item.text;
                        a.addEventListener('click', function(e) {
                            e.preventDefault();
                            searchInput.value = this.dataset.text;
                            studentId.value = this.dataset.id;
                            resultsDiv.style.display = 'none';
                        });
                        resultsDiv.appendChild(a);
                    });
                    resultsDiv.style.display = 'block';
                });
            }, 300);
        });

    // Hide results when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                resultsDiv.style.display = 'none';
            }
        });
    });
</script>

<?php require 'views/layouts/footer.php'; ?>