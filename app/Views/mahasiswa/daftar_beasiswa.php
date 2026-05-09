<?= $this->extend('layout/mahasiswa_template') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-4 text-primary">
    <i class="bi bi-journal-text me-2"></i> Daftar Beasiswa
</h3>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">

        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead class="table-primary text-center">
                    <tr>
                        <th style="width: 50%;">Nama Beasiswa</th>
                        <th style="width: 50%;">Link Pendaftaran</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($beasiswa as $b): ?>
                        <tr>
                            
                            <td class="fw-semibold text-start">
                                <i class="bi bi-mortarboard-fill text-primary me-2"></i>
                                <?= esc($b['nama_beasiswa']) ?>
                            </td>

                            
                            <td class="text-center">
                                <a href="<?= esc($b['link_pendaftaran']) ?>" 
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                   target="_blank">
                                    Kunjungi Website
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
