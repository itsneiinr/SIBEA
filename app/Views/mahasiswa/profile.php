<?= $this->extend('layout/mahasiswa_template'); ?>
<?= $this->section('content'); ?>

<style>
    .profile-wrapper {
        padding: 40px 20px;
    }
    .profile-card {
        background: #dbe7ff;
        padding: 35px;
        border-radius: 22px;
        max-width: 900px;
        margin: auto;
        display: flex;
        gap: 30px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        align-items: center;
    }
    .profile-icon-box {
        width: 230px;
        height: 230px;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .profile-icon-box i {
        font-size: 120px;
        color: #2f4ea1;
    }
    .profile-info label { font-weight: 600; color: #203470; margin-top: 10px; }
    .profile-info input { width: 100%; padding: 8px 10px; border-radius: 6px; border: none; margin-bottom: 10px; }
</style>

<div class="profile-wrapper">
    <h2 class="mb-4">Profile Mahasiswa</h2>

    <div class="profile-card">
        <div class="profile-icon-box">
            <i class="bi bi-person-circle"></i>
        </div>

        <div class="profile-info w-100">
            <label>Nama</label>
            <input type="text" value="<?= esc(session()->get('nama') ?? session()->get('nama_mahasiswa')); ?>" readonly>

            <label>NIM</label>
            <input type="text" value="<?= esc(session()->get('nim')); ?>" readonly>

            <label>Prodi</label>
            <input type="text" value="<?= esc(session()->get('prodi')); ?>" readonly>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
