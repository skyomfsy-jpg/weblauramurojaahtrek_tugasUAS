<?php
require_once 'config.php'; require_once 'includes/functions.php'; require_login();
$id=(int)($_GET['id']??0);
if($id){$s=$db->prepare("DELETE FROM targets WHERE id=? AND user_id=?");$s->execute([$id,$_SESSION['user_id']]);flash('success','Target dan riwayat progresnya berhasil dihapus.');}
redirect('targets.php');
