<?php $title = 'Daftar Siswa'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>

        <!-- Tampilkan pesan import jika ada -->
        <?php if (isset($_GET['import_msg'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?= htmlspecialchars(urldecode($_GET['import_msg'])) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manajemen Siswa</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="/tabungan/students/create" class="btn btn-sm btn-success me-2">
                        <i class="bi bi-plus-circle"></i> Tambah Siswa
                    </a>
                    <a href="/tabungan/students/import" class="btn btn-sm btn-info">
                        <i class="bi bi-file-earmark-excel"></i> Import Excel
                    </a>
                </div>
            </div>

            <!-- Form Pencarian -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Cari NIS, Nama, Kelas" value="<?= htmlspecialchars($search ?? '') ?>">
                        <button class="btn btn-primary d-inline-flex align-items-center gap-1" type="submit">
                            <i class="bi bi-search"></i>
                            <span class="d-none d-sm-inline">Cari</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tabel Siswa -->
            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Saldo</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($students)): ?>
                                <tr><td colspan="5" class="text-center">Tidak ada data siswa</td></tr>
                            <?php else: ?>
                                <?php foreach ($students as $s): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($s['student_id']) ?></td>
                                        <td><?= htmlspecialchars($s['full_name']) ?></td>
                                        <td><?= htmlspecialchars($s['class']) ?></td>
                                        <td>Rp <?= number_format($s['balance'], 0, ',', '.') ?></td>
                                        <td>
                                            <a href="/tabungan/students/edit/<?= $s['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                            <a href="/tabungan/transactions/history?student_id=<?= $s['id'] ?>" class="btn btn-sm btn-info"><i class="bi bi-clock-history"></i></a>
                                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                                <form method="POST" action="/tabungan/students/delete/<?= $s['id'] ?>" style="display:inline;" onsubmit="return confirm('Hapus siswa ini?')">
                                                    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require 'views/layouts/footer.php'; ?>