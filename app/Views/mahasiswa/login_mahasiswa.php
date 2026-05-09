<?= $this->extend('layout/header2'); ?>
<?= $this->section('content'); ?>

<div class="container mt-5 mb-5">
    <div class="text-center mb-4">
        <h4 class="fw-bold">LOGIN MAHASISWA</h4>
    </div>

    <div class="card mx-auto shadow rounded-4" style="max-width: 600px; background-color: #e9efff;">
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
                <script>
                    alert("<?= session()->getFlashdata('success'); ?>");
                </script>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <script>
                    alert("<?= session()->getFlashdata('error'); ?>");
                </script>
            <?php endif; ?>

            <form id="formMahasiswa" method="post">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa" class="form-control" placeholder="Masukkan Nama" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">NIM</label>
                    <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Prodi</label>
                    <select class="form-select" name="prodi" required>
                        <option selected disabled>Pilih Prodi</option>
                        <option>Teknik Informatika</option>
                        <option>Teknik Elektronika</option>
                        <option>Teknik Mesin</option>
                        <option>Teknik Listrik</option>
                        <option>Teknik Pengendalian Pencemaran Lingkungan</option>
                        <option>Teknologi Rekayasa Mekatronika</option>
                        <option>Teknologi Rekayasa Multimedia</option>
                        <option>Teknologi Rekayasa Perangkat Lunak</option>
                        <option>Teknologi Rekayasa Kimia Industri</option>
                        <option>Teknologi Rekayasa Energi Terbarukan</option>
                        <option>Pengembangan Produk Agroindustri</option>
                        <option>Akuntansi Lembaga Keuangan Syariah</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tahun Masuk</label>
                    <input type="number" name="tahun_masuk" class="form-control" placeholder="Masukkan Tahun (contoh: 2023)" required>
                </div>

                <div class="d-flex justify-content-center gap-3 mt-4">
                    <button type="submit" formaction="<?= base_url('/register_mahasiswa'); ?>" class="btn btn-primary px-4 rounded-pill">Daftar</button>
                    <button type="submit" formaction="<?= base_url('/proses_login'); ?>" class="btn btn-success px-4 rounded-pill">Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
