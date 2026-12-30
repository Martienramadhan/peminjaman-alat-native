<div class="container-fluid py-4">
    <h2 class="mb-4 text-dark font-weight-bold">Dashboard Peminjaman Alat</h2>
    <div class="row g-4">
        <!-- Card Total Alat -->
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow-sm h-100">
                <div class="card-header fw-bold">Total Alat</div>
                <div class="card-body">
                    <h3 class="card-title display-5 fw-bold"><?= htmlspecialchars($jumlahAlat); ?></h3>
                </div>
            </div>
        </div>

        <!-- Card Jumlah Alat Tersedia -->
        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm h-100">
                <div class="card-header fw-bold">Jumlah Alat Tersedia</div>
                <div class="card-body">
                    <h3 class="card-title display-5 fw-bold"><?= htmlspecialchars($jumlahTersedia); ?></h3>
                </div>
            </div>
        </div>

        <!-- Card Jumlah Alat Dipinjam -->
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow-sm h-100">
                <div class="card-header fw-bold">Jumlah Alat Dipinjam</div>
                <div class="card-body">
                    <h3 class="card-title display-5 fw-bold"><?= htmlspecialchars($jumlahDipinjam); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>