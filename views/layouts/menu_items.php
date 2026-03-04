<?php
$role = $_SESSION['role'] ?? '';
?>
<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" href="/tabungan/">
            <i class="bi bi-speedometer2"></i> <span class="menu-text">Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/tabungan/students">
            <i class="bi bi-people"></i> <span class="menu-text">Students</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/tabungan/transactions/deposit">
            <i class="bi bi-cash-stack"></i> <span class="menu-text">Deposit</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/tabungan/transactions/withdraw">
            <i class="bi bi-cash"></i> <span class="menu-text">Withdraw</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/tabungan/transactions/history">
            <i class="bi bi-clock-history"></i> <span class="menu-text">Mutasi</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/tabungan/reports">
            <i class="bi bi-file-earmark-bar-graph"></i> <span class="menu-text">Reports</span>
        </a>
    </li>

    <?php if ($role === 'admin'): ?>
        <li class="nav-item">
            <a class="nav-link" href="/tabungan/users">
                <i class="bi bi-person-badge"></i> <span class="menu-text">Users</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/tabungan/auditlogs">
                <i class="bi bi-journal-text"></i> <span class="menu-text">Log Aktivitas</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/tabungan/backup">
                <i class="bi bi-database"></i> <span class="menu-text">Backup</span>
            </a>
        </li>
    <?php endif; ?>

    <li class="nav-item">
        <a class="nav-link text-danger" href="/tabungan/auth/logout">
            <i class="bi bi-box-arrow-right"></i> <span class="menu-text">Logout</span>
        </a>
    </li>
</ul>