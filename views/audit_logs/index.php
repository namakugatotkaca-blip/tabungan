<?php $title = 'Log Aktivitas'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">    
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Log Aktivitas Pengguna</h1>
            </div>

            <!-- Form Filter -->
            <div class="card rounded-4 shadow mb-4">
                <div class="card-body">
                    <form method="GET" action="/tabungan/auditlogs" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Pengguna</label>
                            <select name="user_id" class="form-select">
                                <option value="">-- Semua --</option>
                                <?php
                                $userModel = new User($this->db);
                                $users = $userModel->all();
                                foreach ($users as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= ($_GET['user_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($u['full_name'] . ' (' . $u['username'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($_GET['start_date'] ?? date('Y-m-d', strtotime('-7 days'))) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($_GET['end_date'] ?? date('Y-m-d')) ?>">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Log -->
            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Pengguna</th>
                                    <th>Aksi</th>
                                    <th>Tabel</th>
                                    <th>ID Rekam</th>
                                    <th>IP Address</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($logs)): ?>
                                    <tr><td colspan="7" class="text-center">Tidak ada data log</td></tr>
                                <?php else: ?>
                                    <?php foreach ($logs as $log): ?>
                                        <tr>
                                            <td><?= date('d-m-Y H:i:s', strtotime($log['created_at'])) ?></td>
                                            <td><?= htmlspecialchars($log['full_name'] ?? $log['username'] ?? 'Sistem') ?></td>
                                            <td><?= htmlspecialchars($log['action']) ?></td>
                                            <td><?= htmlspecialchars($log['table_name'] ?? '-') ?></td>
                                            <td><?= $log['record_id'] ?? '-' ?></td>
                                            <td><?= htmlspecialchars($log['ip_address'] ?? '-') ?></td>
                                            <td>
                                                <?php if ($log['old_data'] || $log['new_data']): ?>
                                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?= $log['id'] ?>">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <!-- Modal Detail -->
                                                    <div class="modal fade" id="detailModal<?= $log['id'] ?>" tabindex="-1">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Detail Perubahan</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <?php if ($log['old_data']): ?>
                                                                        <h6>Data Lama:</h6>
                                                                        <pre><?= json_encode(json_decode($log['old_data'], true), JSON_PRETTY_PRINT) ?></pre>
                                                                    <?php endif; ?>
                                                                    <?php if ($log['new_data']): ?>
                                                                        <h6>Data Baru:</h6>
                                                                        <pre><?= json_encode(json_decode($log['new_data'], true), JSON_PRETTY_PRINT) ?></pre>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav aria-label="Page navigation" class="mt-3">
                            <ul class="pagination justify-content-center">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&<?= http_build_query(array_filter($_GET)) ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require 'views/layouts/footer.php'; ?>