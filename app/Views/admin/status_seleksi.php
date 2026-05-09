<?= $this->extend('layout/admin_template'); ?>
<?= $this->section('content'); ?>

<style>
.hero-box {
    background: linear-gradient(135deg, #0d6efd, #6aa7ff);
    border-radius: 18px;
    padding: 26px;
    color: white;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    margin-bottom: 25px;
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

.foto-profil {
    width: 60px;
    height: 70px;
    object-fit: cover;
    border-radius: 6px;
    border: 2px solid #e1e1e1;
}
</style>

<div id="main-content" class="container-fluid">

    <div class="hero-box">
        <h3 class="fw-bold">Status Seleksi Beasiswa</h3>
        <p class="m-0" style="opacity: 0.9;">Berikut hasil seleksi dari seluruh pendaftar.</p>
    </div>

    <div class="info-card">
        <h6 class="fw-bold mb-1">Total Mahasiswa</h6>
        <span class="fs-4 fw-bold text-primary"><?= count($data); ?> Orang</span>
    </div>

    <div class="table-wrapper mt-3">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Beasiswa</th>
                    <th>Foto</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= esc($row['nama_mahasiswa']); ?></td>
                    <td><?= esc($row['nim']); ?></td>
                    <td><?= esc($row['prodi']); ?></td>
                    <td><?= esc($row['nama_beasiswa']); ?></td>
                    <td>
                        <?php if (!empty($row['foto'])): ?>
                            <a href="<?= base_url('uploads/foto_laporan/' . $row['foto']); ?>" target="_blank">
                                <img src="<?= base_url('uploads/foto_laporan/' . $row['foto']); ?>" 
                                    alt="Foto Mahasiswa"
                                     style="width:70px; height:70px; object-fit:cover; border-radius:6px; cursor:pointer;">
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Tidak Ada</span>
                        <?php endif; ?>
                    </td>
                    </td>
                    <td>
                        <?php if ($row['status'] == 'Lolos'): ?>
                            <span class="badge bg-success px-3 py-2">Lolos</span>
                        <?php else: ?>
                            <span class="badge bg-danger px-3 py-2">Tidak Lolos</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection(); ?>
