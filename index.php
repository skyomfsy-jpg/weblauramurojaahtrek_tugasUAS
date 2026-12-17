<?php
require_once 'includes/functions.php';
if (!empty($_SESSION['user_id'])) redirect('dashboard.php');
$pageTitle = 'Pantau hafalan dengan tenang';
require 'includes/header.php';
?>
<section class="hero row align-items-center g-5">
    <div class="col-lg-6">
        <span class="eyebrow"><i class="bi bi-stars"></i> Teman perjalanan menghafal</span>
        <h1>Hafalan terjaga,<br><em>progres</em> lebih terasa.</h1>
        <p class="hero-copy">Ruang sederhana untuk mencatat target hafalan, memantau murojaah, dan melihat perkembangan dari hari ke hari.</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="register.php" class="btn btn-dark-green btn-lg">Mulai mencatat <i class="bi bi-arrow-right ms-1"></i></a>
            <a href="login.php" class="btn btn-outline-secondary btn-lg">Saya sudah punya akun</a>
        </div>
        <div class="hero-note"><i class="bi bi-check-circle-fill"></i> Tidak perlu mengejar sempurna. Yang penting terus kembali.</div>
    </div>
    <div class="col-lg-6">
        <div class="preview-card">
            <div class="preview-top"><span>Perkembangan pekan ini</span><span class="dot-live">● tercatat</span></div>
            <div class="preview-number">68<small>%</small></div>
            <div class="progress custom-progress"><div class="progress-bar" style="width:68%"></div></div>
            <div class="d-flex justify-content-between small muted mt-2"><span>Target hafalan</span><span>17 dari 25 halaman</span></div>
            <div class="preview-divider"></div>
            <div class="d-flex align-items-center gap-3 mb-3"><span class="round-icon"><i class="bi bi-book"></i></span><div><strong>Al-Baqarah</strong><div class="small muted">Hafalan · 12 halaman</div></div><span class="ms-auto status-good">Lancar</span></div>
            <div class="d-flex align-items-center gap-3"><span class="round-icon soft-orange"><i class="bi bi-arrow-repeat"></i></span><div><strong>Juz Amma</strong><div class="small muted">Murojaah · 5 halaman</div></div><span class="ms-auto status-review">Ulangi</span></div>
            <div class="preview-foot">Contoh tampilan ringkasan</div>
        </div>
    </div>
</section>
<section class="feature-row row g-3">
    <div class="col-md-4"><div class="feature-card"><i class="bi bi-bullseye"></i><h3>Tentukan target</h3><p>Buat target hafalan atau amalan sesuai kemampuanmu.</p></div></div>
    <div class="col-md-4"><div class="feature-card"><i class="bi bi-journal-check"></i><h3>Catat progres</h3><p>Simpan aktivitas harian dan tandai kelancarannya.</p></div></div>
    <div class="col-md-4"><div class="feature-card"><i class="bi bi-graph-up-arrow"></i><h3>Lihat perkembangan</h3><p>Persentase capaian dihitung otomatis dari catatanmu.</p></div></div>
</section>
<?php require 'includes/footer.php'; ?>
