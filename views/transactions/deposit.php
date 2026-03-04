<?php $title = 'Setor Tunai'; require 'views/layouts/header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php require 'views/layouts/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" id="mainContent">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Setor Tunai</h1>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <div class="card rounded-4 shadow">
                <div class="card-body">
                    <form method="POST" action="/tabungan/transactions/deposit">
                        <!-- Pencarian Cerdas Siswa -->
                        <div class="mb-3 position-relative">
                            <label class="form-label">Pilih Siswa</label>
                            <input type="text" class="form-control" id="student-search" placeholder="Ketik nama atau NIS..." autocomplete="off"
                            value="<?= isset($_POST['student_id']) ? '' : '' ?>">
                            <input type="hidden" name="student_id" id="student-id" value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>">
                            <div id="student-results" class="list-group" style="position: absolute; z-index: 1000; width: 100%; display: none;"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah (Rp)</label>
                            <input type="number" name="amount" class="form-control" min="1" step="1" required value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Setoran</button>
                        <a href="/tabungan/transactions/history" class="btn btn-secondary rounded-pill px-4">Lihat Riwayat</a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('student-search');
        const studentId = document.getElementById('student-id');
        const resultsDiv = document.getElementById('student-results');
        let timeout = null;

        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value.trim();
            if (query.length < 2) {
                resultsDiv.style.display = 'none';
                return;
            }
            timeout = setTimeout(function() {
                fetch('/tabungan/students/searchJson?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    resultsDiv.innerHTML = '';
                    if (data.length === 0) {
                        resultsDiv.style.display = 'none';
                        return;
                    }
                    data.forEach(item => {
                        const a = document.createElement('a');
                        a.href = '#';
                        a.className = 'list-group-item list-group-item-action';
                        a.textContent = item.text;
                        a.dataset.id = item.id;
                        a.dataset.text = item.text;
                        a.addEventListener('click', function(e) {
                            e.preventDefault();
                            searchInput.value = this.dataset.text;
                            studentId.value = this.dataset.id;
                            resultsDiv.style.display = 'none';
                        });
                        resultsDiv.appendChild(a);
                    });
                    resultsDiv.style.display = 'block';
                });
            }, 300);
        });

    // Hide results when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                resultsDiv.style.display = 'none';
            }
        });
    });
</script>
<?php require 'views/layouts/footer.php'; ?>