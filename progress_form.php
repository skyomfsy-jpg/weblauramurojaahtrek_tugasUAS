<?php
require_once 'config.php';require_once 'includes/functions.php';require_login();
$targetId=(int)($_GET['target_id']??0);$editId=(int)($_GET['id']??0);$row=null;
if($editId){$s=$db->prepare("SELECT * FROM progress WHERE id=? AND user_id=?");$s->execute([$editId,$_SESSION['user_id']]);$row=$s->fetch();if(!$row)redirect('history.php');$targetId=(int)$row['target_id'];}
$s=$db->prepare("SELECT * FROM targets WHERE id=? AND user_id=?");$s->execute([$targetId,$_SESSION['user_id']]);$target=$s->fetch();if(!$target)redirect('targets.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$tanggal=$_POST['tanggal']??date('Y-m-d');$jumlah=(int)($_POST['jumlah']??0);$kelancaran=$_POST['kelancaran']??'Lancar';$catatan=trim($_POST['catatan']??'');
 if($jumlah<1||!in_array($kelancaran,['Lancar','Perlu Murojaah'],true))$error='Jumlah harus minimal 1 dan status harus dipilih.';
 else{if($editId){$q=$db->prepare("UPDATE progress SET tanggal=?,jumlah=?,kelancaran=?,catatan=? WHERE id=? AND user_id=?");$q->execute([$tanggal,$jumlah,$kelancaran,$catatan,$editId,$_SESSION['user_id']]);}else{$q=$db->prepare("INSERT INTO progress(target_id,user_id,tanggal,jumlah,kelancaran,catatan) VALUES(?,?,?,?,?,?)");$q->execute([$targetId,$_SESSION['user_id'],$tanggal,$jumlah,$kelancaran,$catatan]);}flash('success',$editId?'Catatan progres diperbarui.':'Progres berhasil dicatat.');redirect('history.php');}
}
$v=fn($k,$d='')=>e($_POST[$k]??($row[$k]??$d));
$pageTitle='Catat progres';require 'includes/header.php';
?>
<div class="form-page"><a class="back-link" href="history.php"><i class="bi bi-arrow-left"></i> Kembali ke riwayat</a><h1><?= $editId?'Edit catatan':'Catat progres' ?></h1><p class="muted mb-4">Target: <strong><?=e($target['judul'])?></strong></p>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<form method="post" class="form-card"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="row g-3"><div class="col-md-6"><label class="form-label">Tanggal</label><input type="date" class="form-control" name="tanggal" value="<?=$v('tanggal',date('Y-m-d'))?>" required></div><div class="col-md-6"><label class="form-label">Jumlah (<?=e($target['satuan'])?>)</label><input type="number" min="1" class="form-control" name="jumlah" value="<?=$v('jumlah','1')?>" required></div></div>
<div class="mt-3"><label class="form-label">Tingkat kelancaran</label><select class="form-select" name="kelancaran"><option <?=$v('kelancaran','Lancar')==='Lancar'?'selected':''?>>Lancar</option><option <?=$v('kelancaran')==='Perlu Murojaah'?'selected':''?>>Perlu Murojaah</option></select></div>
<div class="mt-3"><label class="form-label">Catatan (opsional)</label><textarea class="form-control" rows="3" name="catatan" placeholder="Bagian yang perlu diulang atau catatan lainnya"><?=$v('catatan')?></textarea></div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-dark-green">Simpan catatan</button><a href="history.php" class="btn btn-light">Batal</a></div>
</form></div>
<?php require 'includes/footer.php'; ?>
