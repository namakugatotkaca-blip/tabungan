<?php $title = 'Manajemen Pengguna'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Pengguna Sistem</h1>
                <a href="/tabungan/users/create" class="btn btn-sm btn-success"><i class="bi bi-plus-circle"></i> Tambah User</a>
            </div>

            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th>Terakhir Login</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?= $u['id'] ?></td>
                                    <td><?= htmlspecialchars($u['username']) ?></td>
                                    <td><?= htmlspecialchars($u['full_name']) ?></td>
                                    <td><span class="badge bg-info"><?= htmlspecialchars($u['role_name']) ?></span></td>
                                    <td><?= $u['last_login'] ? date('d-m-Y H:i', strtotime($u['last_login'])) : '-' ?></td>
                                    <td>
                                        <a href="/tabungan/users/edit/<?= $u['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                            <form method="POST" action="/tabungan/users/delete/<?= $u['id'] ?>" style="display:inline;" onsubmit="return confirm('Hapus user ini?')">
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require 'views/layouts/footer.php'; ?>