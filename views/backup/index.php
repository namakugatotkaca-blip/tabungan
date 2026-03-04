<?php $title = 'Backup & Restore'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Backup & Restore Database</h1>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="card rounded-4 shadow">
                        <div class="card-header bg-primary text-white">Backup Database</div>
                        <div class="card-body">
                            <p>Download file SQL backup seluruh database.</p>
                            <a href="/tabungan/backup/backup" class="btn btn-primary"><i class="bi bi-download"></i> Download Backup</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card rounded-4 shadow">
                        <div class="card-header bg-warning">Restore Database</div>
                        <div class="card-body">
                            <p class="text-danger">Perhatian: Restore akan menimpa data yang ada.</p>
                            <form method="POST" enctype="multipart/form-data" action="/tabungan/backup/restore">
                                <div class="mb-3">
                                    <label class="form-label">File SQL</label>
                                    <input type="file" name="sql_file" class="form-control" accept=".sql" required>
                                </div>
                                <button type="submit" class="btn btn-warning" onclick="return confirm('Yakin akan merestore database? Data saat ini akan hilang.')"><i class="bi bi-upload"></i> Restore</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require 'views/layouts/footer.php'; ?>