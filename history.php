<?php
require_once 'config.php';require_once 'includes/functions.php';require_login();
$s=$db->prepare("SELECT p.*,t.judul,t.satuan FROM progress p JOIN targets t ON t.id=p.target_id WHERE p.user_id=? ORDER BY p.tanggal DESC,p.id DESC");
$s->execute([$_SESSION['user_id']]);$rows=$s->fetchAll();
$pageTitle='Riwayat progres';require 'includes/header.php';
?>
<div class="page-heading"><span class="eyebrow">JEJAK KECIL SETIAP HARI</span><h1>Riwayat progres</h1><p class="muted">Semua catatan hafalan dan murojaah tersimpan di sini.</p></div>
<div class="table-wrap"><table class="table align-middle mb-0"><thead><tr><th>Tanggal</th><th>Target</th><th>Jumlah</th><th>Kelancaran</th><th>Catatan</th><th class="text-end">Aksi</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="6"><div class="empty-inline">Belum ada riwayat. Pilih target lalu mulai catat progresmu.</div></td></tr><?php else:foreach($rows as $r):?><tr><td><?=date('d M Y',strtotime($r['tanggal']))?></td><td><strong><?=e($r['judul'])?></strong></td><td><?= (int)$r['jumlah']?> <?=e($r['satuan'])?></td><td><span class="condition <?=$r['kelancaran']==='Lancar'?'condition-good':'condition-review'?>"><?=e($r['kelancaran'])?></span></td><td class="small muted"><?=e($r['catatan'])?></td><td class="text-end"><a class="table-action" href="progress_form.php?id=<?=(int)$r['id']?>"><i class="bi bi-pencil"></i></a> <a class="table-action text-danger" href="progress_delete.php?id=<?=(int)$r['id']?>" data-confirm="Hapus catatan progres ini?"><i class="bi bi-trash"></i></a></td></tr><?php endforeach;endif;?>
</tbody></table></div>
<?php require 'includes/footer.php'; ?>
