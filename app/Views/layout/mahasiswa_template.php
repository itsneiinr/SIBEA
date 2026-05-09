<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Menu Mahasiswa' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ====== SIDEBAR ====== */
        #sidebar {
            width: 220px;
            height: 100vh;
            background: #fff;
            box-shadow: 2px 0 10px rgba(0,0,0,0.08);
            position: fixed;
            top: 0;
            left: -250px; /* collapsed default */
            padding-top: 70px;
            transition: all 0.35s ease;
            z-index: 1050;
        }

        #sidebar.active {
            left: 0; /* expanded */
        }

        #sidebar .nav-link {
            display: flex;
            align-items: center;
            color: #0d6efd;
            font-weight: 500;
            padding: 10px 18px;
            margin: 6px 12px;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        #sidebar .nav-link:hover {
            background: rgba(13,110,253,0.1);
        }

        #sidebar .nav-link.active {
            background: #0d6efd;
            color: #fff;
        }

        /* ====== NAVBAR ====== */
        nav.navbar {
            padding: 0.5rem 1rem;
            z-index: 1100;
        }

        /* ====== MAIN CONTENT ====== */
        #main-content {
            margin-left: 0; /* default collapsed */
            transition: all 0.35s ease;
            padding: 80px 20px 50px 20px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        #main-content.shifted {
            margin-left: 220px; /* space for expanded sidebar */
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
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-dark bg-primary fixed-top d-flex align-items-center">
    <button class="toggle-btn me-3 text-white border-0 bg-transparent" id="toggleSidebar">
        <i class="bi bi-list fs-4"></i>
    </button>
    <span class="navbar-brand fw-semibold fs-5">INFORMASI BEASISWA KAMPUS</span>
    <div class="ms-auto d-flex align-items-center text-white">
        <div class="rounded-circle bg-white text-primary d-flex justify-content-center align-items-center me-2"
             style="width:36px; height:36px;">
            <i class="bi bi-person-fill fs-6"></i>
        </div>
        <span class="fw-semibold"><?= esc(session()->get('nama') ?? session()->get('nama_mahasiswa')); ?></span>
    </div>
</nav>

<!-- ===== SIDEBAR ===== -->
<div id="sidebar">
    <a href="<?= base_url('dashboard_mahasiswa'); ?>" class="nav-link <?= uri_string() == 'dashboard_mahasiswa' ? 'active' : '' ?>">
        <i class="bi bi-house-door me-2"></i> Dashboard
    </a>
    <a href="<?= base_url('dashboard_mahasiswa') . '#info-beasiswa'; ?>" class="nav-link <?= (uri_string() == 'dashboard_mahasiswa' && isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '#info-beasiswa') !== false) ? 'active' : '' ?>">
        <i class="bi bi-mortarboard me-2"></i> Info Beasiswa
    </a>
    <a href="<?= base_url('daftar_beasiswa'); ?>" class="nav-link <?= uri_string() == 'daftar_beasiswa' ? 'active' : '' ?>">
        <i class="bi bi-journal-text me-2"></i> Daftar Beasiswa
    </a>
    <a href="<?= base_url('data_pendaftar'); ?>" class="nav-link <?= uri_string() == 'data_pendaftar' ? 'active' : '' ?>">
        <i class="bi bi-check-circle me-2"></i> Data Pendaftar
    </a>
    <a href="<?= base_url('laporan'); ?>" class="nav-link <?= uri_string() == 'laporan' ? 'active' : '' ?>">
        <i class="bi bi-people me-2"></i> Laporan
    </a>
    <a href="<?= base_url('unduh_bukti'); ?>" class="nav-link <?= uri_string() == 'unduh_bukti' ? 'active' : '' ?>">
        <i class="bi bi-download me-2"></i> Unduh Bukti
    </a>
    <a href="<?= base_url('profile_mahasiswa'); ?>" class="nav-link <?= uri_string() == 'profile' ? 'active' : '' ?>">
        <i class="bi bi-person-circle me-2"></i> Profile
    </a>
    <hr class="mx-3">
    <div class="sidebar-footer">
        <a href="<?= base_url('logout_mahasiswa'); ?>" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div id="main-content">
    <?= $this->renderSection('content'); ?>
</div>

<script>
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('main-content');


toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    mainContent.classList.toggle('shifted');
});

// Smooth scroll ketika ada fragment #info-beasiswa
document.addEventListener('DOMContentLoaded', function () {
    if (window.location.hash) {
        const id = window.location.hash.slice(1);
        const el = document.getElementById(id);
        if (el) {
            setTimeout(() => {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
    }
});
</script>

</body>
</html>
