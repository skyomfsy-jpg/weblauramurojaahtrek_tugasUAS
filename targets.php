<?php
require_once 'config.php'; require_once 'includes/functions.php'; require_login();
$stmt = $db->prepare("SELECT t.*, COALESCE(SUM(p.jumlah),0) AS tercapai FROM targets t LEFT JOIN progress p ON p.target_id=t.id AND p.user_id=t.user_id WHERE t.user_id=? GROUP BY t.id ORDER BY t.created_at DESC");
$stmt->execute([$_SESSION['user_id']]); $targets=$stmt->fetchAll();
$pageTitle='Target saya'; require 'includes/header.php';
?>
<div class="page-heading d-flex justify-content-between align-items-end flex-wrap gap-3"><div><span class="eyebrow">DAFTAR RENCANA</span><h1>Target saya</h1><p class="muted mb-0">Atur target yang ingin kamu capai.</p></div><a href="target_form.php" class="btn btn-dark-green"><i class="bi bi-plus-lg me-1"></i> Target baru</a></div>
<?php if (!$targets): ?><div class="empty-state"><i class="bi bi-bullseye"></i><h3>Belum ada target</h3><p>Tambahkan hafalan atau amalan harian yang ingin dipantau.</p><a class="btn btn-dark-green" href="target_form.php">Tambah target</a></div>
<?php else: ?><div class="table-wrap"><table class="table align-middle mb-0"><thead><tr><th>Nama target</th><th>Jenis</th><th>Progres</th><th>Periode mulai</th><th class="text-end">Aksi</th></tr></thead><tbody>
<?php foreach($targets as $t): $p=min(100,(int)round($t['tercapai']/max(1,$t['target_total'])*100)); ?>
<tr><td><strong><?= e($t['judul']) ?></strong><div class="small muted"><?= e($t['deskripsi']) ?></div></td><td><?= e($t['jenis']) ?></td><td style="min-width:160px"><div class="d-flex justify-content-between small"><span><?= (int)$t['tercapai'] ?>/<?= (int)$t['target_total'] ?> <?= e($t['satuan']) ?></span><b><?= $p ?>%</b></div><div class="progress custom-progress mt-1"><div class="progress-bar" style="width:<?= $p ?>%"></div></div></td><td><?= date('d M Y',strtotime($t['tanggal_mulai'])) ?></td><td class="text-end"><a class="table-action" href="progress_form.php?target_id=<?= (int)$t['id'] ?>" title="Catat progres"><i class="bi bi-plus-circle"></i></a> <a class="table-action" href="target_form.php?id=<?= (int)$t['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></a> <a class="table-action text-danger" href="target_delete.php?id=<?= (int)$t['id'] ?>" data-confirm="Hapus target ini beserta seluruh riwayat progresnya?" title="Hapus"><i class="bi bi-trash"></i></a></td></tr>
<?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
