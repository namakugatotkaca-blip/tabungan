<?php $title = 'Import Siswa dari Excel'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Import Data Siswa</h1>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" action="/tabungan/students/import">
                        <div class="mb-3">
                            <label class="form-label">File Excel</label>
                            <input type="file" name="excel_file" class="form-control" accept=".xlsx,.xls,.csv" required>
                            <div class="form-text">Format kolom: NIS, Nama Lengkap, Kelas, No Telepon, Alamat (baris pertama sebagai header).</div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Import</button>
                        <a href="/tabungan/students" class="btn btn-secondary rounded-pill px-4">Kembali</a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require 'views/layouts/footer.php'; ?>