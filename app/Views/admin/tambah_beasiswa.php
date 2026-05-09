<?= $this->extend('layout/admin_template'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">

    <h3 class="fw-bold mb-3">Tambah Beasiswa</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="<?= base_url('/admin/beasiswa/simpan'); ?>" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Beasiswa</label>
                    <input type="text" name="nama_beasiswa" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penyelenggara</label>
                    <input type="text" name="penyelenggara" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Link Video Profile</label>
                    <input type="text" name="video_profile" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Link Pendaftaran</label>
                    <input type="text" name="link_pendaftaran" class="form-control" required>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('/admin/beasiswa'); ?>" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>
