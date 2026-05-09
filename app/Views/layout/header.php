<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Tanpa Logo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background-color: #f2f8ff;">

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0d6efd;">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">

        <!-- Judul kiri -->
        <span class="navbar-brand fw-bold text-white">INFORMASI BEASISWA KAMPUS</span>

        <!-- Profil kanan -->
        <div class="d-flex align-items-center text-white">
            <div class="rounded-circle bg-white text-primary d-flex justify-content-center align-items-center me-2" 
                 style="width:36px; height:36px;">
                <i class="bi bi-person-fill fs-6"></i>
            </div>

            <div class="text-end">
                <span class="fw-semibold d-block"><?= esc(session()->get('admin_username')); ?></span>
            </div>
        </div>

    </div>
</nav>

<!-- Konten utama -->
<div class="container-fluid px-0">
    <?= $this->renderSection('content'); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
