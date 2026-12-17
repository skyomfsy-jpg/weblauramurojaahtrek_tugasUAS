<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_login();
$userId = (int)$_SESSION['user_id'];

$stmt = $db->prepare("SELECT COUNT(*) AS total FROM targets WHERE user_id = ?");
$stmt->execute([$userId]); $totalTargets = (int)$stmt->fetch()['total'];

$stmt = $db->prepare("SELECT COALESCE(SUM(p.jumlah),0) AS total FROM progress p WHERE p.user_id = ?");
$stmt->execute([$userId]); $totalProgress = (int)$stmt->fetch()['total'];

$stmt = $db->prepare("SELECT t.*, COALESCE(SUM(p.jumlah),0) AS tercapai
    FROM targets t LEFT JOIN progress p ON p.target_id=t.id AND p.user_id=t.user_id
    WHERE t.user_id=? GROUP BY t.id ORDER BY t.created_at DESC LIMIT 6");
$stmt->execute([$userId]); $targets = $stmt->fetchAll();

$stmt = $db->prepare("SELECT p.*, t.judul, t.satuan FROM progress p JOIN targets t ON t.id=p.target_id WHERE p.user_id=? ORDER BY p.tanggal DESC, p.id DESC LIMIT 5");
$stmt->execute([$userId]); $recent = $stmt->fetchAll();

$pageTitle = 'Ringkasan';
require 'includes/header.php';
?>
<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div><span class="eyebrow">RUANG PROGRES PRIBADI</span><h1>Assalamualaikum, <?= e($_SESSION['nama']) ?>.</h1><p class="muted mb-0">Pelan-pelan saja, yang penting tetap berjalan.</p></div>
    <a href="target_form.php" class="btn btn-dark-green"><i class="bi bi-plus-lg me-1"></i> Tambah target</a>
</div>
<div class="row g-3 stats-row">
    <div class="col-md-4"><div class="stat-card"><span class="stat-icon"><i class="bi bi-bullseye"></i></span><div class="stat-label">Target aktif</div><div class="stat-number"><?= $totalTargets ?></div><div class="stat-foot">Target yang kamu buat</div></div></div>
    <div class="col-md-4"><div class="stat-card"><span class="stat-icon icon-orange"><i class="bi bi-journal-check"></i></span><div class="stat-label">Total progres</div><div class="stat-number"><?= $totalProgress ?></div><div class="stat-foot">Akumulasi satuan tercatat</div></div></div>
    <div class="col-md-4"><div class="stat-card quote-stat"><i class="bi bi-quote"></i><p>Amalan yang paling dicintai Allah adalah yang dilakukan terus-menerus walaupun sedikit.</p><small>HR. Bukhari dan Muslim</small></div></div>
</div>
<div class="section-heading"><div><h2>Target yang sedang dijaga</h2><p>Persentase dihitung dari jumlah progres dibanding target.</p></div><a href="targets.php">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
<div class="row g-3">
<?php if (!$targets): ?><div class="col-12"><div class="empty-state"><i class="bi bi-journal-plus"></i><h3>Belum ada target</h3><p>Buat target pertamamu, misalnya hafalan 5 halaman atau murojaah satu surah.</p><a href="target_form.php" class="btn btn-dark-green">Buat target</a></div></div>
<?php else: foreach ($targets as $t): $percent = min(100, (int)round(($t['tercapai'] / max(1, $t['target_total'])) * 100)); ?>
<div class="col-md-6"><div class="target-card">
    <div class="d-flex justify-content-between align-items-start"><div><span class="type-label"><?= e($t['jenis']) ?></span><h3><?= e($t['judul']) ?></h3></div><span class="percent"><?= $percent ?>%</span></div>
    <div class="progress custom-progress mt-3"><div class="progress-bar" style="width:<?= $percent ?>%"></div></div>
    <div class="d-flex justify-content-between small muted mt-2"><span><?= (int)$t['tercapai'] ?> / <?= (int)$t['target_total'] ?> <?= e($t['satuan']) ?></span><span><?= e($t['tanggal_mulai']) ?></span></div>
    <div class="card-actions"><a href="progress_form.php?target_id=<?= (int)$t['id'] ?>"><i class="bi bi-plus-circle"></i> Catat progres</a><a href="target_form.php?id=<?= (int)$t['id'] ?>">Atur target</a></div>
</div></div>
<?php endforeach; endif; ?>
</div>
<div class="section-heading mt-5"><div><h2>Catatan terbaru</h2><p>Aktivitas yang terakhir kamu masukkan.</p></div><a href="history.php">Buka riwayat <i class="bi bi-arrow-right"></i></a></div>
<div class="table-wrap">
<table class="table align-middle mb-0"><thead><tr><th>Tanggal</th><th>Target</th><th>Jumlah</th><th>Kondisi</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="4" class="text-center muted py-4">Belum ada catatan progres.</td></tr><?php else: foreach ($recent as $r): ?>
<tr><td><?= date('d M Y', strtotime($r['tanggal'])) ?></td><td><?= e($r['judul']) ?></td><td><?= (int)$r['jumlah'] ?> <?= e($r['satuan']) ?></td><td><span class="condition <?= $r['kelancaran']==='Lancar'?'condition-good':'condition-review' ?>"><?= e($r['kelancaran']) ?></span></td></tr>
<?php endforeach; endif; ?>
</tbody></table></div>
<?php require 'includes/footer.php'; ?>
