<?= $this->extend('layout/header2'); ?>
<?= $this->section('content'); ?>

<style>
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

.toggle-btn {
    border: none;
    background: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
}

.navbar {
    height: 58px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

#main-content {
    margin-left: 0;
    transition: all 0.35s ease;
    padding: 70px 25px 40px 25px; 
    background-color: #f8f9fa;
    min-height: 100vh;
}

#main-content.shifted {
    margin-left: 220px;
}

h2.fw-bold {
    font-size: 1.6rem;
    margin-bottom: 1.2rem;
}

.card {
    border: none;
    border-radius: 12px;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.card h3 {
    font-size: 1.4rem;
    color: #0d6efd;
}

.row.g-3 .card {
    padding: 12px;
}

canvas {
    max-height: 240px !important;
}

.card h6 {
    font-size: 0.95rem;
    font-weight: 600;
    color: #0d6efd;
    margin-bottom: 12px;
}

@media (max-width: 992px) {
    #main-content.shifted {
        margin-left: 0;
    }
    h2.fw-bold {
        font-size: 1.4rem;
    }
    canvas {
        max-height: 200px !important;
    }
}
</style>

<nav class="navbar navbar-dark bg-primary fixed-top px-3 d-flex align-items-center">
    <button class="toggle-btn me-3" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>
    <span class="navbar-brand fw-semibold fs-6">SISTEM INFORMASI BEASISWA KAMPUS</span>

    <div class="ms-auto d-flex align-items-center text-white">
        <div class="rounded-circle bg-white text-primary d-flex justify-content-center align-items-center me-2" style="width:36px; height:36px;">
            <i class="bi bi-person-fill fs-6"></i>
        </div>
        <span class="fw-semibold"><?= esc(session()->get('admin_username')); ?></span>
    </div>
</nav>

<div id="sidebar">
<a href="<?= base_url('/'); ?>" class="nav-link active">
    <i class="bi bi-house-door me-2"></i> Home
</a>
    <a href="<?= base_url('admin/beasiswa'); ?>" class="nav-link"><i class="bi bi-mortarboard me-2"></i> Kelola Beasiswa</a>
    <a href="<?= base_url('admin/data_pendaftar'); ?>" class="nav-link"><i class="bi bi-people me-2"></i> Data Pendaftar</a>
    <a href="<?= base_url('admin/status_seleksi'); ?>" class="nav-link"><i class="bi bi-check-circle me-2"></i> Status Seleksi</a>
    <a href="<?= base_url('admin/generate_surat'); ?>" class="nav-link"><i class="bi bi-folder-check me-2"></i> Generate Surat</a>
    <a href="<?= base_url('/logout_mahasiswa'); ?>" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>

</div>

<div id="main-content" class="container-fluid">
    <h2 class="fw-bold">Selamat Datang, <?= esc(session()->get('admin_username')); ?> 👋</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card text-center py-3">
                <p class="fw-bold">Total Beasiswa Aktif</p>
                <h3><?= esc($total_beasiswa); ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card text-center py-3">
                <p class="fw-bold">Jumlah Pendaftar</p>
                <h3><?= esc($jumlah_pendaftar); ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card text-center py-3">
                <p class="fw-bold">Pendaftar Lolos Seleksi</p>
                <h3><?= esc($lolos); ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card text-center py-3">
                <p class="fw-bold">Pendaftar Tidak Lolos</p>
                <h3><?= esc($tidak_lolos); ?></h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card p-3">
                <h6>Diagram Pendaftar per Beasiswa</h6>
                <canvas id="chartBeasiswa"></canvas>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card p-3">
                <h6>Jumlah Pendaftar per Program Studi</h6>
                <canvas id="chartProdi"></canvas>
            </div>
        </div>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const chartBeasiswa = document.getElementById('chartBeasiswa').getContext('2d');
new Chart(chartBeasiswa, {
    type: 'pie',
    data: {
        labels: <?= json_encode($chart_beasiswa_labels); ?>,
        datasets: [{
            data: <?= json_encode($chart_beasiswa_values); ?>,
            backgroundColor: ['#4bc0c0', '#36a2eb', '#0d6efd', '#ff6384', '#ffcd56']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>

<script>
const chartProdi = document.getElementById('chartProdi').getContext('2d');
new Chart(chartProdi, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chart_prodi_labels); ?>,
        datasets: [{
            label: 'Jumlah Pendaftar',
            data: <?= json_encode($chart_prodi_values); ?>,
            backgroundColor: '#0d6efd'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>


<?= $this->endSection(); ?>