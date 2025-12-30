<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/navbar_siswa'); ?>

<div class="container my-4">
    <div class="row g-4">

        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">Halo, <?= $this->session->userdata('nama'); ?> 👋</h5>
                    <p class="text-muted mb-0">Selamat datang di Sistem Prakerin</p>
                </div>
            </div>
        </div>

        <!-- Card Menu -->
        <div class="col-md-3 col-6">
            <div class="card menu-card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-clipboard-check fs-1 text-primary"></i>
                    <h6 class="mt-2">Absensi</h6>
                    <a href="<?= base_url('siswa/absensi'); ?>" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card menu-card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-journal-text fs-1 text-success"></i>
                    <h6 class="mt-2">Laporan</h6>
                    <a href="<?= base_url('siswa/laporan'); ?>" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card menu-card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-person-lines-fill fs-1 text-warning"></i>
                    <h6 class="mt-2">Profil</h6>
                    <a href="<?= base_url('siswa/profil'); ?>" class="stretched-link"></a>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card menu-card shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-file-earmark-pdf fs-1 text-danger"></i>
                    <h6 class="mt-2">Nilai</h6>
                    <a href="<?= base_url('siswa/nilai'); ?>" class="stretched-link"></a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $this->load->view('template/footer'); ?>
