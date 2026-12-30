<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/gallery_helper.php';
if (!isset($db)) die('Veritabanı bağlantısı kurulamadı.');
ebbEnsureGalleryTables($db);
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) { header('Location: login.php'); exit(); }
$imageDir=__DIR__.'/images'; if(!is_dir($imageDir)) mkdir($imageDir,0755,true);
function validStatus(string $s): string { return in_array($s,['yayinda','yapim','taslak','arsiv'],true)?$s:'arsiv'; }
function redirectStatus(string $s): string { return ['yayinda'=>'yayinda','yapim'=>'yapim','taslak'=>'taslak','arsiv'=>'arsiv'][$s]??'guncellendi'; }
function saveCover(string $field, string $old=''): string {
    global $imageDir;
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return $old;
    $ext=strtolower(pathinfo($_FILES[$field]['name'],PATHINFO_EXTENSION)); if(!in_array($ext,['jpg','jpeg','png','webp'],true)) return $old;
    if((int)$_FILES[$field]['size']>5*1024*1024) return $old;
    if($ext==='jpeg')$ext='jpg'; $name='blog_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext; if(move_uploaded_file($_FILES[$field]['tmp_name'],$imageDir.'/'.$name)) return $name; return $old;
}
if(isset($_GET['gallery_delete_id'],$_GET['yazi_id'])&&ctype_digit((string)$_GET['gallery_delete_id'])&&ctype_digit((string)$_GET['yazi_id'])){ ebbDeleteGalleryItem($db,'blog',(int)$_GET['gallery_delete_id'],$imageDir); header('Location: blog.php?duzenle_id='.(int)$_GET['yazi_id']); exit(); }
if(isset($_GET['sil_id'])&&ctype_digit((string)$_GET['sil_id'])){ $id=(int)$_GET['sil_id']; foreach(ebbGalleryRows($db,'blog',$id) as $g){ ebbDeleteGalleryItem($db,'blog',(int)$g['id'],$imageDir);} $s=$db->prepare('DELETE FROM blog_yazilari WHERE id=?');$s->execute([$id]);header('Location: blog.php?durum=silindi');exit(); }
if(isset($_GET['status_id'],$_GET['status'])&&ctype_digit((string)$_GET['status_id'])){ $st=validStatus((string)$_GET['status']);$s=$db->prepare('UPDATE blog_yazilari SET durum=? WHERE id=?');$s->execute([$st,(int)$_GET['status_id']]);header('Location: blog.php?durum='.redirectStatus($st));exit(); }
if(isset($_GET['duplicate_id'])&&ctype_digit((string)$_GET['duplicate_id'])){ $id=(int)$_GET['duplicate_id'];$s=$db->prepare('SELECT * FROM blog_yazilari WHERE id=?');$s->execute([$id]);$row=$s->fetch(PDO::FETCH_ASSOC);if($row){$q=$db->prepare('INSERT INTO blog_yazilari (kategori,baslik,kisa_aciklama,icerik,kapak_gorseli,durum) VALUES (?,?,?,?,?,?)');$q->execute([$row['kategori']??'Blog',($row['baslik']??'Yazı').' (Kopya)',$row['kisa_aciklama']??'',$row['icerik']??'',$row['kapak_gorseli']??'','arsiv']);$new=(int)$db->lastInsertId();foreach(ebbGalleryRows($db,'blog',$id) as $g){$db->prepare("INSERT INTO blog_gorselleri (yazi_id,dosya_adi,sira) VALUES (?,?,?)")->execute([$new,$g['dosya_adi'],$g['sira']??0]);}}header('Location: blog.php?durum=kopyalandi');exit(); }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=isset($_POST['yazi_id'])&&ctype_digit((string)$_POST['yazi_id'])?(int)$_POST['yazi_id']:null;$kategori=trim((string)($_POST['kategori']??'Blog'));$baslik=trim((string)($_POST['baslik']??''));$ozet=trim((string)($_POST['kisa_aciklama']??''));$icerik=(string)($_POST['icerik']??'');$durum=validStatus((string)($_POST['submit_action']??'arsiv')); if($baslik===''){header('Location: blog.php');exit();}
    $old=trim((string)($_POST['eski_gorsel']??''));$cover=saveCover('kapak_gorseli',$old);
    if($id){$q=$db->prepare('UPDATE blog_yazilari SET kategori=?,baslik=?,kisa_aciklama=?,icerik=?,kapak_gorseli=?,durum=? WHERE id=?');$q->execute([$kategori,$baslik,$ozet,$icerik,$cover,$durum,$id]);if(isset($_FILES['ek_gorseller']))ebbSaveGalleryUploads($db,'blog',$id,$_FILES['ek_gorseller'],$imageDir);header('Location: blog.php?durum=guncellendi');exit();}
    $q=$db->prepare('INSERT INTO blog_yazilari (kategori,baslik,kisa_aciklama,icerik,kapak_gorseli,durum) VALUES (?,?,?,?,?,?)');$q->execute([$kategori,$baslik,$ozet,$icerik,$cover,$durum]);$new=(int)$db->lastInsertId();if(isset($_FILES['ek_gorseller']))ebbSaveGalleryUploads($db,'blog',$new,$_FILES['ek_gorseller'],$imageDir);header('Location: blog.php?durum=ok');exit();
}
header('Location: blog.php');
