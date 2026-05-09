<?= $this->extend('layout/admin_template'); ?>
<?= $this->section('content'); ?>

<div class="hero-box">
    <h3 class="fw-bold">Buat Surat Penerima Beasiswa</h3>
    <p class="m-0">Berikut daftar mahasiswa yang lolos seleksi.</p>
</div>

<div class="table-wrapper mt-3">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Beasiswa</th>
                <th>Surat</th>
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
                    <?php if (!empty($row['surat_generated']) && $row['surat_generated'] == 1): ?>
                        <span class="badge bg-success px-3 py-2">✔ Completed</span>
                    <?php else: ?>
                        <a href="<?= base_url('admin/generate-surat/buat/' . $row['id']); ?>" 
                           class="btn btn-primary btn-sm">
                           Generate Surat
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?= $this->endSection(); ?>
