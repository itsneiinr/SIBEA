<?= $this->extend('layout/admin_template'); ?>
<?= $this->section('content'); ?>
<div id="main-content" class="container-fluid">

    <h3 class="fw-bold mb-3">Kelola Beasiswa</h3>

    <a href="<?= base_url('admin/beasiswa/tambah'); ?>" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Beasiswa
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Nama Beasiswa</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($beasiswa as $row) : ?>
                        <tr>
                            <td><?= esc($row['nama_beasiswa']); ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('admin/beasiswa/edit/' . $row['id_beasiswa']); ?>" 
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <a href="<?= base_url('admin/beasiswa/hapus/' . $row['id_beasiswa']); ?>"
                                   onclick="return confirm('Yakin menghapus?')"  
                                   class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>
