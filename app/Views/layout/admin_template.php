<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Menu Admin' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /*  SIDEBAR  */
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
            z-index: 2000;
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

        /* ====== NAVBAR TOGGLE ====== */
        .toggle-btn {
            border: none;
            background: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* ===== MAIN CONTENT SHIFTING ===== */
        #main-content {
            margin-left: 0;
            padding: 80px 30px;
            transition: all 0.35s ease;
            position: relative;
            z-index: 100; 
        }

        #main-content.shifted {
            margin-left: 220px;
        }

        nav.navbar {
            z-index: 3000;
        }
    </style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-dark bg-primary fixed-top px-3 d-flex align-items-center">
    <button class="toggle-btn me-3" id="toggleSidebar">
        <i class="bi bi-list"></i>
    </button>

    <span class="navbar-brand fw-semibold fs-6">INFORMASI BEASISWA KAMPUS</span>

    <div class="ms-auto d-flex align-items-center text-white">
        <div class="rounded-circle bg-white text-primary d-flex justify-content-center align-items-center me-2"
             style="width:36px; height:36px;">
            <i class="bi bi-person-fill fs-6"></i>
        </div>
        <span class="fw-semibold"><?= esc(session()->get('admin_username')); ?></span>
    </div>
</nav>

<!-- ===== SIDEBAR ===== -->
<div id="sidebar">

    <a href="<?= base_url('/admin/dashboard_admin'); ?>" 
       class="nav-link <?= (uri_string() == 'admin/dashboard_admin') ? 'active' : '' ?>">
        <i class="bi bi-house-door me-2"></i> Dashboard
    </a>

    <a href="<?= base_url('admin/beasiswa'); ?>" 
       class="nav-link <?= (uri_string() == 'admin/beasiswa') ? 'active' : '' ?>">
        <i class="bi bi-mortarboard me-2"></i> Kelola Beasiswa
    </a>

    <a href="<?= base_url('admin/pendaftar'); ?>" 
       class="nav-link <?= (uri_string() == 'admin/pendaftar') ? 'active' : '' ?>">
        <i class="bi bi-people me-2"></i> Data Pendaftar
    </a>

    <a href="<?= base_url('admin/status_seleksi'); ?>" 
       class="nav-link <?= (uri_string() == 'admin/status_seleksi') ? 'active' : '' ?>">
        <i class="bi bi-check-circle me-2"></i> Status Seleksi
    </a>

    <a href="<?= base_url('admin/generate_surat'); ?>" 
       class="nav-link <?= (uri_string() == 'admin/generate_surat') ? 'active' : '' ?>">
        <i class="bi bi-folder-check me-2"></i> Generate Surat
    </a>

    <a href="<?= base_url('/logout_admin'); ?>" class="nav-link text-danger">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>

</div>

<!-- ===== MAIN CONTENT ===== -->
<div id="main-content">
    <?= $this->renderSection('content'); ?>
</div>

<script>
const toggleBtn = document.getElementById("toggleSidebar");
const sidebar = document.getElementById("sidebar");
const mainContent = document.getElementById("main-content");

toggleBtn.addEventListener("click", () => {
    sidebar.classList.toggle("active");
    mainContent.classList.toggle("shifted");
});
</script>

</body>
</html>
