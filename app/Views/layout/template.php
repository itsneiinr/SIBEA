<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Beasiswa Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
<a class="navbar-brand d-flex align-items-center fw-bold" href="#">
  <img src="<?= base_url('img/logo.png'); ?>" alt="Logo" width="40" height="40" class="me-2">
  INFORMASI BEASISWA KAMPUS
</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown">
        Login
    </a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="<?= base_url('login-mahasiswa'); ?>">Mahasiswa</a></li>
        <li><a class="dropdown-item" href="<?= base_url('login-admin'); ?>">Admin</a></li>
    </ul>
</li>

            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<?= $this->renderSection('content'); ?>

<!-- Footer -->
<footer class="bg-primary text-white mt-5 py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-6 d-flex align-items-start">
                  <img src="<?= base_url('img/logo.png'); ?>" alt="Logo" width="100" height="100" class="me-3">
          <div>
                 <h6 class="fw-bold">Sistem Informasi Beasiswa</h6>
                 <p>Menyediakan informasi beasiswa kampus dengan cepat dan mudah.</p>
         </div>
            </div>

            <div class="col-md-6">
                <h6 class="fw-bold">Tentang Kami</h6>
                <p>
                    <i class="bi bi-envelope-fill me-2"></i> Email : info@beasiswa-kampus.ac.id<br>
                    <i class="bi bi-telephone-fill me-2"></i> Telp : (021) 1234-5678<br>
                    <i class="bi bi-geo-alt-fill me-2"></i> Alamat : Jl. Sikadya No.53 Cilacap: info@beasiswa-kampus.ac.id<br>
                </p>
            </div>
        </div>
        <hr>
        <p class="text-center mb-0">© 2025 Sistem Informasi Beasiswa Kampus</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
