<?php $title = 'Dashboard'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">

            <!-- Pesan selamat datang di sini -->
            <div class="alert alert-info rounded-4 shadow-sm mb-4 mt-4">
                <i class="bi bi-person-circle"></i> Selamat datang, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>! 
                Anda login sebagai <span class="badge bg-primary"><?= htmlspecialchars($_SESSION['role']) ?></span>.
            </div>
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <!-- Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card text-white bg-primary rounded-4 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Total Siswa</h5>
                            <h2><?= $totalStudents ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success rounded-4 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Total Saldo</h5>
                            <h2>Rp <?= number_format($totalBalance, 0, ',', '.') ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-info rounded-4 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Setor (Bulan Ini)</h5>
                            <h2>Rp <?= number_format($depositsThisMonth, 0, ',', '.') ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning rounded-4 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Tarik (Bulan Ini)</h5>
                            <h2>Rp <?= number_format($withdrawalsThisMonth, 0, ',', '.') ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Baris baru: Statistik Harian -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card text-white bg-primary rounded-4 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Siswa Bertransaksi Hari Ini</h5>
                            <h2><?= $dailyStudents ?></h2>
                            <small class="text-white-50"><?= date('d M Y') ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success rounded-4 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Setor Hari Ini</h5>
                            <h2>Rp <?= number_format($dailyDeposit, 0, ',', '.') ?></h2>
                            <small class="text-white-50"><?= date('d M Y') ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-info rounded-4 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Tarik Hari Ini</h5>
                            <h2>Rp <?= number_format($dailyWithdrawal, 0, ',', '.') ?></h2>
                            <small class="text-white-50"><?= date('d M Y') ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning rounded-4 shadow">
                        <div class="card-body">
                            <h5 class="card-title">Selisih Hari Ini</h5>
                            <h2>Rp <?= number_format($dailyNet, 0, ',', '.') ?></h2>
                            <small class="text-white-50"><?= date('d M Y') ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <h5 class="card-title">Grafik Transaksi 7 Hari Terakhir</h5>
                    <canvas id="transactionChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('transactionChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($dates) ?>,
            datasets: [
                {
                    label: 'Setor',
                    data: <?= json_encode($depositData) ?>,
                    borderColor: 'rgb(40, 167, 69)',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.1
                },
                {
                    label: 'Tarik',
                    data: <?= json_encode($withdrawalData) ?>,
                    borderColor: 'rgb(255, 193, 7)',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    tension: 0.1
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });
</script>
<?php require 'views/layouts/footer.php'; ?>