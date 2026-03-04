<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Tabunganku' ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="/tabungan/assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/tabungan/assets/favicon/favicon-16x16.png">
    <link rel="apple-touch-icon" href="/tabungan/assets/favicon/apple-touch-icon.png">
    <link rel="shortcut icon" href="/tabungan/assets/favicon/favicon.ico">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="/tabungan/assets/css/custom.css" rel="stylesheet">
</head>
<body>
    <header class="py-2">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-auto">
                    <img src="/tabungan/assets/images/logo.png" height="40" alt="Logo Tabunganku">
                </div>
                <div class="col">
                    <h1 class="h3 mb-0">Tabunganku</h1>
                    <small>Sistem Manajemen Tabungan Siswa</small>
                </div>
                <div class="col-auto d-flex align-items-center">
                    <?php if (isset($_SESSION['username'])): ?>
                        <span class="d-inline-flex align-items-center me-3">
                            <i class="bi bi-person-circle me-2"></i>
                            <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?>
                        </span>
                    <?php endif; ?>
                    
                    <!-- Tombol untuk collapse sidebar di desktop -->
                    <button class="btn btn-outline-light d-none d-md-inline-block me-2" type="button" id="sidebarToggle">
                        <i class="bi bi-layout-sidebar"></i>
                    </button>
                    
                    <!-- Tombol untuk offcanvas di mobile -->
                    <button class="btn btn-outline-light d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Offcanvas Sidebar untuk mobile -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title" id="offcanvasSidebarLabel">Menu Tabunganku</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <nav class="sidebar-mobile">
                <?php require 'views/layouts/menu_items.php'; ?>
            </nav>
        </div>
    </div>