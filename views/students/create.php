<?php $title = 'Tambah Siswa'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Tambah Siswa Baru</h1>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <form method="POST" action="/tabungan/students/create">
                        <div class="mb-3">
                            <label class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="student_id" class="form-control" required value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas <span class="text-danger">*</span></label>
                            <input type="text" name="class" class="form-control" required value="<?= htmlspecialchars($_POST['class'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
                        <a href="/tabungan/students" class="btn btn-secondary rounded-pill px-4">Batal</a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require 'views/layouts/footer.php'; ?>