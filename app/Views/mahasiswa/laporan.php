<?= $this->extend('layout/mahasiswa_template') ?>
<?= $this->section('content') ?>

<style>
    .form-box {
        background: #eef4ff;
        padding: 40px;
        border-radius: 16px;
        max-width: 850px;
        margin: auto;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
    }
</style>

<h3 class="fw-bold mb-4 text-primary">
    <i class="bi bi-people me-2"></i> Laporan Penerima Beasiswa
</h3>

<div class="form-box">

    <!-- ALERT -->
    <?php if (session()->getFlashdata('success')): ?>
        <script>
            alert("Data berhasil dikirim!\nSilahkan cek di halaman Unduh Bukti.");
            window.location.href = "<?= base_url('/unduh_bukti'); ?>";
        </script>
    <?php endif; ?>

    <?php if (session()->getFlashdata('gagal')): ?>
        <script>
            alert("Data berhasil disimpan.");
            window.location.href = "<?= base_url('/dashboard_mahasiswa'); ?>";
        </script>
    <?php endif; ?>


    <form action="<?= base_url('/laporan/simpan'); ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <!-- NAMA -->
        <div class="mb-3">
            <label>Nama Mahasiswa</label>
            <input type="text" class="form-control" 
                   name="nama_mahasiswa" 
                   value="<?= esc(session()->get('nama')); ?>" readonly>
        </div>

        <!-- NIM -->
        <div class="mb-3">
            <label>NIM</label>
            <input type="text" class="form-control"
                   name="nim"
                   value="<?= esc(session()->get('nim')); ?>" readonly>
        </div>

        <!-- PRODI -->
        <div class="mb-3">
            <label>Prodi</label>
            <input type="text" class="form-control"
                   name="prodi"
                   value="<?= esc(session()->get('prodi')); ?>" readonly>
        </div>

        
        <!-- //BEASISWA -> AMBIL OTOMATIS -->
        <div class="mb-3">
            <label>Beasiswa Yang Diajukan</label>
            <input type="text" class="form-control" 
                   name="nama_beasiswa"
                   value="<?= isset($pendaftar->beasiswa) ? $pendaftar->beasiswa : '' ?>" 
                   readonly>
        </div>

        <!-- PENYELENGGARA (SELECT OPTION) -->
        <div class="mb-3">
            <label>Penyelenggara</label>
            <select name="penyelenggara" class="form-select" required>
                <option value="" disabled selected>Pilih Penyelenggara...</option>
                <option value="Pertamina Foundation">Pertamina Foundation</option>
                <option value="Kemdikbud">Kemdikbud</option>
                <option value="Politeknik Negeri Cilacap">Politeknik Negeri Cilacap</option>
                <option value="IOM">IOM</option>
            </select>
        </div>

        <!-- PERIODE (DATE INPUT) -->
        <div class="mb-3">
            <label>Periode</label>
            <input type="date" class="form-control" 
                   name="periode" required>
        </div>

        <!-- FOTO -->
        <div class="mb-3">
            <label>Upload Bukti</label>
            <input type="file" class="form-control" name="foto" accept="image/*" required>
        </div>

        <!-- STATUS -->
        <div class="mb-3">
            <label>Status Beasiswa</label>
            <select name="status" class="form-select" required>
                <option value="" disabled selected>Pilih Status...</option>
                <option value="Lolos">Lolos</option>
                <option value="Tidak Lolos">Tidak Lolos</option>
            </select>
        </div>

        <!-- BUTTON -->
        <button class="btn btn-primary" type="submit">SIMPAN</button>
        <button class="btn btn-secondary" type="reset">RESET</button>

    </form>
</div>

<?= $this->endSection(); ?>
