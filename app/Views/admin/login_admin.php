<?= $this->extend('layout/header2'); ?>
<?= $this->section('content'); ?>

<div class="container mt-5" style="max-width: 420px;">
    <div class="card shadow-lg border-0">
        <div class="card-body p-4">

            <h3 class="text-center fw-bold mb-3">Login Admin</h3>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error'); ?></div>
            <?php endif; ?>

            <form action="<?= base_url('/authadmin/login'); ?>" method="post">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>
