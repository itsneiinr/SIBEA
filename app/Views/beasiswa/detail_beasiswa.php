<?= $this->extend('layout/header2'); ?>
<?= $this->section('content'); ?>

<style>
    body { background: #f5f7ff; }
    .detail-wrapper { max-width: 1100px; margin: auto; }
    .back-icon {
        font-size: 22px; font-weight: 700; color: #2f3bd1; text-decoration: none;
        padding: 6px 10px; border-radius: 10px; background: #e8eaff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.2s;
    }
    .back-icon:hover { background: #d5d9ff; color: #1d28b3; transform: translateX(-3px); }
    .detail-title { font-weight: 800; text-align: center; letter-spacing: 1px; color: #2e3a8c; }
    .detail-container {
        background: #ffffff; padding: 35px; border-radius: 22px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1); margin-top: 20px; transition: 0.3s;
    }
    .detail-container:hover { box-shadow: 0 12px 28px rgba(0,0,0,0.12); }
    .detail-box {
        background: linear-gradient(145deg, #e6ebff, #d5ddff);
        padding: 28px; border-radius: 18px; min-height: 300px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.08); transition: 0.3s;
    }
    .detail-box:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
    .section-title { font-weight: 700; margin-bottom: 15px; font-size: 18px; color: #2c3488; }
    .desc-text { font-size: 15px; color: #4a4a4a; line-height: 1.6; }
    .deadline-box { margin-top: 25px; background: #fff; padding: 10px 15px; border-radius: 10px;
        display: inline-block; box-shadow: 0 4px 12px rgba(0,0,0,0.07); }
    .deadline-text { margin: 0; font-weight: 600; color: #2e3a8c; }
</style>

<div class="container-fluid mt-3 detail-wrapper">

    <!-- Tombol kembali -->
    <div class="back-link mb-2">
        <a href="<?= base_url('/dashboard_mahasiswa'); ?>" class="back-icon">&larr;</a>
    </div>

    <h2 class="detail-title">Detail Beasiswa</h2>

    <div class="detail-container">

        <h4 class="text-center fw-bold mb-4" style="color:#1f2599;">
            <?= esc($beasiswa['nama_beasiswa']); ?>
        </h4>

        <div class="row">

            <!-- KIRI -->
            <div class="col-md-6 mb-4">
                <div class="detail-box">
                    <p class="section-title">DESKRIPSI SINGKAT BEASISWA</p>

                    <p class="desc-text">
                        <?= nl2br(esc($beasiswa['deskripsi'])); ?>
                    </p>

                    <p class="desc-text mt-3">
                        Penyelenggara:
                        <br><b><?= esc($beasiswa['penyelenggara']); ?></b>
                    </p>

                    <div class="deadline-box mt-4">
                        <p class="deadline-text">Deadline: <b><?= esc($beasiswa['deadline']); ?></b></p>
                    </div>
                </div>
            </div>

            <!-- KANAN -->
            <div class="col-md-6 mb-4">
                <div class="detail-box">
                    <p class="section-title text-center">VIDEO PROFILE</p>

                    <div class="ratio ratio-16x9 video-box">
                        <iframe src="<?= esc($beasiswa['video_profile']); ?>" allowfullscreen></iframe>
                    </div>

                    <p class="mt-3 desc-text text-center">
                        <a href="<?= esc($beasiswa['video_profile']); ?>" target="_blank" style="color:#2333d1; text-decoration:none;">
                            Klik di sini jika video tidak tampil
                        </a>
                    </p>
                </div>
            </div>

        </div>

    </div>

</div>

<?= $this->endSection(); ?>
