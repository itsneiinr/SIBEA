<?= $this->extend('layout/mahasiswa_template') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-4 text-primary">
    <i class="bi bi-person-plus-fill me-2"></i> Data Pendaftar Beasiswa
</h3>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">

    <form action="<?= base_url('/mahasiswa/simpan'); ?>" method="post">

            <!-- NAMA -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" 
                       class="form-control rounded-pill" 
                       name="nama" 
                       value="<?= esc(session()->get('nama')); ?>" 
                       readonly>
            </div>

             <div class="mb-3">
                <label class="form-label fw-semibold">NIM</label>
                <input type="text" 
                       class="form-control rounded-pill" 
                       name="nim" 
                       value="<?= esc(session()->get('nim')); ?>" 
                       readonly>
            </div>

            <!-- PRODI -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Prodi</label>
                <input type="text" 
                       class="form-control rounded-pill" 
                       name="prodi" 
                       value="<?= esc(session()->get('prodi')); ?>" 
                       readonly>
            </div>

            <!-- BEASISWA -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Beasiswa yang Diajukan</label>
                <select name="beasiswa" class="form-select rounded-pill" required>
                    <option value="" disabled selected>Pilih Beasiswa...</option>
                    <option value="Pertamina Foundation">Pertamina Foundation</option>
                    <option value="KIPK">KIPK</option>
                    <option value="IOM">IOM</option>
                </select>
            </div>

            <!-- TOMBOL -->
            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4 rounded-pill">
                    <i class="bi bi-send-check me-1"></i> Kirim Data
                </button>
            </div>

        </form>

    </div>
</div>

<?= $this->endSection() ?>
