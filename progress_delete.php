<?php
require_once 'config.php';require_once 'includes/functions.php';require_login();
$id=(int)($_GET['id']??0);
if($id){$s=$db->prepare("DELETE FROM progress WHERE id=? AND user_id=?");$s->execute([$id,$_SESSION['user_id']]);flash('success','Catatan progres berhasil dihapus.');}
redirect('history.php');
