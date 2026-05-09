<?= $this->extend('layout/mahasiswa_template'); ?>
<?= $this->section('content'); ?>

<style>
.card-center {
    width: 340px;
    margin: 40px auto;
    padding: 30px;
    background: #eaf2ff;
    border-radius: 15px;
    text-align: center;
}

.card-center i {
    font-size: 60px;
}

.btn-unduh {
    margin-top: 20px;
    padding: 10px 25px;
    border-radius: 30px;
    font-weight: 600;
}
</style>

<div class="container mt-4">
    <h3 class="fw-bold text-center">Surat Keterangan Penerima Beasiswa</h3>

    <div class="card-center">

        <!-- KONDISI: TIDAK LOLOS -->
        <?php if ($surat && isset($surat['status']) && $surat['status'] === 'Tidak Lolos'): ?>
            
            <i class="bi bi-x-circle-fill" style="color: red;"></i>

            <p class="mt-3 fw-semibold text-danger">
                Status Beasiswa: TIDAK LOLOS
            </p>

            <p style="font-size: 14px;">
                Mohon maaf, Anda tidak lolos pada seleksi beasiswa ini.
            </p>

        <!-- KONDISI: LOLOS & SURAT TERSEDIA-->
        <?php elseif ($surat && isset($surat['surat_generated']) && $surat['surat_generated'] == 1): ?>

            <i class="bi bi-check-circle-fill" style="color: #2ecc71;"></i>

            <p class="mt-3 fw-semibold">Data Berhasil Disimpan!</p>
            <p style="font-size: 14px;">
                Klik untuk unduh surat keterangan penerima beasiswa.
            </p>

            <a href="<?= base_url('mahasiswa/download-surat/' . $surat['id']) ?>" 
               class="btn btn-primary btn-unduh">
               UNDUH BUKTI
            </a>

        <!--KONDISI: LOLOS tapi surat belum dibuat-->
        <?php else: ?>

            <i class="bi bi-clock-fill" style="color:#2980b9;"></i>

            <p class="mt-3 fw-semibold">Data Berhasil Disimpan!</p>
            <p style="font-size: 14px;">
                Silakan tunggu max 1x24 jam untuk mengunduh laporan. <br>
                Setelah admin generate surat, tombol unduh akan tersedia.
            </p>

        <?php endif; ?>
    </div>
</div>

<?= $this->endSection(); ?>
