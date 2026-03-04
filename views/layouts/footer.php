<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Footer -->
<footer class="bg-light py-3 mt-4 border-top">
    <div class="container-fluid text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <small class="text-muted d-block">
                    &copy; <?= date('Y') ?> <strong>Tabunganku</strong> – Sistem Manajemen Tabungan Siswa
                </small>
                <small class="text-muted d-block mt-1">
                    Dikembangkan oleh <strong>DA</strong> | Versi 1.0.0
                </small>
            </div>
        </div>
    </div>
</footer>

<!-- Script untuk toggle sidebar (sudah ada sebelumnya) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('desktopSidebar');
        const mainContent = document.getElementById('mainContent');
        
        if (sidebarToggle && sidebar && mainContent) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                if (sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('col-md-3', 'col-lg-2');
                    sidebar.classList.add('col-md-1', 'col-lg-1');
                    mainContent.classList.remove('col-md-9', 'col-lg-10');
                    mainContent.classList.add('col-md-11', 'col-lg-11');
                } else {
                    sidebar.classList.add('col-md-3', 'col-lg-2');
                    sidebar.classList.remove('col-md-1', 'col-lg-1');
                    mainContent.classList.add('col-md-9', 'col-lg-10');
                    mainContent.classList.remove('col-md-11', 'col-lg-11');
                }
            });
        }
    });
</script>
</body>
</html>