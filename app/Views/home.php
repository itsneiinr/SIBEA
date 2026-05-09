<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<!-- Header / Hero Section -->
<div class="hero text-white d-flex align-items-center" 
     style="background: url('<?= base_url('img/gkb.jpg'); ?>') center/cover no-repeat; height: 600px;">
    <div class="container text-start">
        <h1 class="fw-bold">INFORMASI<br>
             BEASISWA KAMPUS</h1>
        <p>Daftar, pantau, dan dapatkan<br>
            informasi beasiswa dengan mudah</p>
    </div>
</div>

<!-- Profil Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h3 class="fw-bold">SEKILAS TENTANG<br>SISTEM INFORMASI BEASISWA<br>KAMPUS</h3>
                <p>
                    Sistem Informasi Beasiswa Kampus adalah platform digital yang memudahkan mahasiswa 
                    dalam mengakses informasi, melakukan pendaftaran, dan memantau proses seleksi 
                    beasiswa secara online. Sistem ini dirancang untuk mendukung pengelolaan beasiswa 
                    yang cepat, transparan, dan terintegrasi antara mahasiswa dan pihak kampus.
                </p>
            </div>
            <div class="col-md-5 text-center">
                <img src="<?= base_url('img/pf.jpg'); ?>" alt="Mahasiswa" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Fitur Section -->
<section class="py-5">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-3 mb-3">
                <div class="p-4 border rounded shadow-sm">
                    <i class="bi bi-mortarboard fs-1 text-primary"></i>
                    <h6 class="mt-3">Berbagai Jenis Beasiswa</h6>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-4 border rounded shadow-sm">
                    <i class="bi bi-pencil-square fs-1 text-primary"></i>
                    <h6 class="mt-3">Pendaftaran Online</h6>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-4 border rounded shadow-sm">
                    <i class="bi bi-check-circle fs-1 text-primary"></i>
                    <h6 class="mt-3">Pantau Status Seleksi</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
