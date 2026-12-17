<?php
require_once 'config.php'; require_once 'includes/functions.php'; require_login();
$id=(int)($_GET['id']??0); $target=null;
if($id){$s=$db->prepare("SELECT * FROM targets WHERE id=? AND user_id=?");$s->execute([$id,$_SESSION['user_id']]);$target=$s->fetch();if(!$target)redirect('targets.php');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $judul=trim($_POST['judul']??'');$jenis=$_POST['jenis']??'Hafalan';$deskripsi=trim($_POST['deskripsi']??'');
 $total=(int)($_POST['target_total']??0);$satuan=trim($_POST['satuan']??'Halaman');$mulai=$_POST['tanggal_mulai']??date('Y-m-d');$selesai=$_POST['tanggal_selesai']?:null;
 if($judul===''||$total<1||$satuan==='')$error='Nama target, jumlah target, dan satuan wajib diisi.';
 elseif(!in_array($jenis,['Hafalan','Amalan'],true))$error='Jenis target tidak valid.';
 else{
  if($id){$q=$db->prepare("UPDATE targets SET judul=?,jenis=?,deskripsi=?,target_total=?,satuan=?,tanggal_mulai=?,tanggal_selesai=? WHERE id=? AND user_id=?");$q->execute([$judul,$jenis,$deskripsi,$total,$satuan,$mulai,$selesai,$id,$_SESSION['user_id']]);}
  else{$q=$db->prepare("INSERT INTO targets(user_id,judul,jenis,deskripsi,target_total,satuan,tanggal_mulai,tanggal_selesai) VALUES(?,?,?,?,?,?,?,?)");$q->execute([$_SESSION['user_id'],$judul,$jenis,$deskripsi,$total,$satuan,$mulai,$selesai]);}
  flash('success',$id?'Target berhasil diperbarui.':'Target berhasil ditambahkan.');redirect('targets.php');
 }
}
$v=fn($key,$default='')=>e($_POST[$key]??($target[$key]??$default));
$pageTitle=$id?'Edit target':'Tambah target';require 'includes/header.php';
?>
<div class="form-page"><a class="back-link" href="targets.php"><i class="bi bi-arrow-left"></i> Kembali ke target</a><h1><?= $id?'Edit target':'Buat target baru' ?></h1><p class="muted mb-4">Tentukan tujuan yang realistis dan mudah dipantau.</p>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<form method="post" class="form-card"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="mb-3"><label class="form-label">Nama target</label><input class="form-control" name="judul" placeholder="Contoh: Hafalan Surah Al-Mulk" value="<?=$v('judul')?>" required></div>
<div class="row g-3"><div class="col-md-6"><label class="form-label">Jenis</label><select class="form-select" name="jenis"><option <?=$v('jenis','Hafalan')==='Hafalan'?'selected':''?>>Hafalan</option><option <?=$v('jenis')==='Amalan'?'selected':''?>>Amalan</option></select></div><div class="col-md-6"><label class="form-label">Jumlah target</label><input class="form-control" type="number" min="1" name="target_total" value="<?=$v('target_total','5')?>" required></div></div>
<div class="row g-3 mt-1"><div class="col-md-6"><label class="form-label">Satuan</label><input class="form-control" name="satuan" value="<?=$v('satuan','Halaman')?>" placeholder="Halaman, ayat, kali..." required></div><div class="col-md-6"><label class="form-label">Tanggal mulai</label><input class="form-control" type="date" name="tanggal_mulai" value="<?=$v('tanggal_mulai',date('Y-m-d'))?>" required></div></div>
<div class="mt-3"><label class="form-label">Batas waktu (opsional)</label><input class="form-control" type="date" name="tanggal_selesai" value="<?=$v('tanggal_selesai')?>"></div>
<div class="mt-3"><label class="form-label">Catatan target</label><textarea class="form-control" rows="3" name="deskripsi" placeholder="Misalnya: dilakukan setelah Subuh"><?=$v('deskripsi')?></textarea></div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-dark-green"><?= $id?'Simpan perubahan':'Simpan target' ?></button><a href="targets.php" class="btn btn-light">Batal</a></div>
</form></div>
<?php require 'includes/footer.php'; ?>
