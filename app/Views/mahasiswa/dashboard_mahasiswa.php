<?= $this->extend('layout/header2'); ?>
<?= $this->section('content'); ?>

<style>
/* ====== SIDEBAR ====== */
#sidebar {
    width: 220px;
    height: 100vh;
    background: #ffffffee;
    backdrop-filter: blur(10px);
    border-right: 1px solid rgba(0,0,0,0.1);
    position: fixed;
    top: 0;
    left: -250px;
    padding-top: 70px;
    transition: all 0.35s ease;
    z-index: 1000;
    box-shadow: 2px 0 8px rgba(0,0,0,0.08);
}

#sidebar.active {
    left: 0;
}

#sidebar .nav-link {
    display: flex;
    align-items: center;
    color: #0d6efd;
    font-weight: 500;
    padding: 9px 16px;
    border-radius: 8px;
    margin: 5px 12px;
    text-decoration: none;
    transition: all 0.25s ease;
}

#sidebar .nav-link:hover {
    background: #0d6efd;
    color: white;
    transform: translateX(4px);
}

#sidebar .nav-link.active {
    background: #0d6efd;
    color: white;
}

/* ====== TOGGLE NAVBAR ====== */
.toggle-btn {
    border: none;
    background: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
}

/* ====== NAVBAR ====== */
.navbar {
    height: 58px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

/* ====== MAIN CONTENT ====== */
#main-content {
    margin-left: 0;
    transition: all 0.35s ease;
    padding: 80px 20px 50px 20px;
    background-color: #f8f9fa;
    min-height: 100vh;
}

#main-content.shifted {
    margin-left: 220px;
}

/* ====== HERO SECTION ====== */
.hero-section {
    background: linear-gradient(135deg, #0d6efd 0%, #6ea8fe 100%);
    color: #fff;
    border-radius: 15px;
    padding: 40px 20px;
    margin-bottom: 40px;
    text-align: center;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

/* ====== CARD STYLE ====== */
.card {
    border: none;
    border-radius: 12px;
    background-color: #ffffff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    padding: 20px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

/* ====== BEASISWA CONTAINER ====== */
.beasiswa-container {
    display: flex;
    justify-content: center;
    gap: 2rem;
    flex-wrap: wrap;
}

/* ====== FOOTER ====== */
.footer {
    text-align: center;
    color: #888;
    font-size: 14px;
    margin-top: 60px;
}

/* ====== RESPONSIVE ====== */
@media (max-width: 992px) {
    #main-content.shifted {
        margin-left: 0;
    }
    #sidebar {
        width: 200px;
    }
}
</style>
<!-- ====== NAVBAR ====== -->
<nav class="navbar navbar-dark bg-primary fixed-top d-flex align-items-center">
    <button class="toggle-btn me-3 text-white border-0 bg-transparent" id="toggleSidebar">
        <i class="bi bi-list fs-4"></i>
    </button>
    <span class="navbar-brand fw-semibold fs-5">SISTEM INFORMASI BEASISWA</span>
    <div class="ms-auto d-flex align-items-center text-white">
        <div class="rounded-circle bg-white text-primary d-flex justify-content-center align-items-center me-2" style="width:40px; height:40px;">
            <i class="bi bi-person-fill fs-5"></i>
        </div>
        <span class="fw-semibold"><?= esc(session()->get('nama')); ?></span>
    </div>
</nav>

<!-- ====== SIDEBAR ====== -->
<div id="sidebar">
    <a href="<?= base_url('/'); ?>" class="nav-link active"><i class="bi bi-house-door me-2"></i> Home</a>
    <a href="#info-beasiswa" class="nav-link"><i class="bi bi-mortarboard me-2"></i> Info Beasiswa</a>
    <a href="<?= base_url('/daftar_beasiswa'); ?>" class="nav-link"><i class="bi bi-journal-text me-2"></i> Daftar Beasiswa</a>
    <a href="<?= base_url('/data_pendaftar'); ?>" class="nav-link"><i class="bi bi-check-circle me-2"></i> Data Pendaftar</a>
    <a href="<?= base_url('/laporan'); ?>" class="nav-link"><i class="bi bi-people me-2"></i> Laporan</a>
    <a href="<?= base_url('/unduh_bukti'); ?>" class="nav-link"><i class="bi bi-download me-2"></i> Unduh Bukti</a>
    <a href="<?= base_url('/profile_mahasiswa'); ?>" class="nav-link"><i class="bi bi-person-circle me-2"></i> Profile</a>
    <hr class="mx-3">
    <a href="<?= base_url('/logout_mahasiswa'); ?>" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>
<!-- ====== MAIN CONTENT ====== -->
<div id="main-content" class="container-fluid">

    <div class="hero-section">
        <h2 class="fw-bold mb-2">Selamat Datang, <?= strtoupper(session()->get('nama')); ?> 👋</h2>
        <p class="mb-0">Program Studi: <strong><?= session()->get('prodi'); ?></strong></p>
        <p class="small mt-2">Temukan berbagai program beasiswa yang sesuai dengan minat dan prestasimu!</p>
    </div>

    <h5 class="text-center fw-bold mb-4 text-primary">🎓 Beasiswa Terbaru</h5>

    <div class="beasiswa-container">

    <?php foreach ($beasiswa as $b): ?>
        <div class="card text-center" style="width: 260px;">
            <h6 class="fw-bold text-primary"><?= esc($b['nama_beasiswa']); ?></h6>
            <p class="small text-muted"><?= esc($b['deskripsi']); ?></p>
            <p class="small mb-2"><strong>Deadline:</strong> <?= esc($b['deadline']); ?></p>
           <a href="<?= base_url('detail_beasiswa/' . $b['id_beasiswa']); ?>" class="btn btn-primary btn-sm px-3">Lihat Detail</a>

        </div>
    <?php endforeach; ?>

</div>

      
    </div>

    <div class="footer mt-5">
        <p>© <?= date('Y'); ?> Sistem Informasi Beasiswa Kampus. All rights reserved.</p>
    </div>

</div>

<script>
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('main-content');

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    mainContent.classList.toggle('shifted');
});
</script>

<?= $this->endSection(); ?>