<?= $this->extend('layout/admin_template'); ?>
<?= $this->section('content'); ?>

<style>
#main-content {
    margin-left: 0;
    transition: all 0.35s ease;
    padding: 75px 30px 40px 30px;
    background: #f2f6fc;
    min-height: 100vh;
}

#main-content.shifted {
    margin-left: 220px;
}

.hero-box {
    background: linear-gradient(135deg, #0d6efd, #6aa7ff);
    border-radius: 18px;
    padding: 26px;
    color: white;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    margin-bottom: 25px;
}

.info-card {
    background: #ffffff;
    padding: 18px;
    border-radius: 14px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    border-left: 5px solid #0d6efd;
    margin-bottom: 20px;
}

.table-wrapper {
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    background: white;
}

.table thead {
    background: linear-gradient(to right, #0d6efd, #4b9cff);
    color: white;
}

.table th {
    padding: 14px;
    font-size: 15px;
    font-weight: 600;
}

.table tbody tr {
    border-bottom: 1px solid rgba(0,0,0,0.08);
    background: #f9fbff;
}

.table tbody tr:nth-child(even) {
    background: #eef4ff; 
}

.table tbody tr:hover {
    background: #dbe8ff;
    transition: 0.2s ease;
}

.table td {
    padding: 13px 14px;
    font-size: 14.2px;
}
</style>

<div id="main-content" class="container-fluid">
    <div class="hero-box">
        <h3 class="fw-bold">Data Pendaftar Beasiswa</h3>
        <p class="m-0" style="opacity: 0.9;">
            Berikut adalah daftar mahasiswa yang telah mengajukan permohonan beasiswa.
        </p>
    </div>

    <div class="info-card">
        <h6 class="fw-bold mb-1">Total Pendaftar</h6>
        <span class="fs-4 fw-bold text-primary"><?= count($pendaftar); ?> Mahasiswa</span>
    </div>

    <div class="table-wrapper mt-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Beasiswa Yang Diajukan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendaftar as $row): ?>
                <tr>
                    <td><?= esc($row['nama']); ?></td>
                    <td><?= esc($row['prodi']); ?></td>
                    <td><?= esc($row['beasiswa']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection(); ?>
