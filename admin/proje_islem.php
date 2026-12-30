<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) { header('Location: login.php'); exit(); }
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/gallery_helper.php';
require_once __DIR__ . '/portfoy_kategori_helper.php';
if (!isset($db)) { die('Veritabanı bağlantısı kurulamadı.'); }
ebbEnsureGalleryTables($db);
$imageDir=__DIR__.'/images';

function normalizeProjectStatus(string $status): string {
    return in_array($status, ['yayinda','yapim','taslak','arsiv'], true) ? $status : 'arsiv';
}

if (isset($_GET['gallery_delete_id'], $_GET['project_id']) && ctype_digit((string)$_GET['gallery_delete_id']) && ctype_digit((string)$_GET['project_id'])) {
    ebbDeleteGalleryItem($db,'project',(int)$_GET['gallery_delete_id'],$imageDir);
    header('Location: proje.php?duzenle_id='.(int)$_GET['project_id'].'&durum=gorsel_silindi'); exit();
}

if (isset($_GET['status_id'], $_GET['status']) && ctype_digit((string)$_GET['status_id'])) {
    $status = normalizeProjectStatus((string)$_GET['status']);
    $stmt = $db->prepare('UPDATE projeler SET durum = ? WHERE id = ?');
    $stmt->execute([$status, (int)$_GET['status_id']]);
    header('Location: proje.php?durum=' . urlencode($status)); exit();
}
if (isset($_GET['publish_id']) && ctype_digit((string)$_GET['publish_id'])) { header('Location: proje_islem.php?status_id='.(int)$_GET['publish_id'].'&status=yayinda'); exit(); }
if (isset($_GET['archive_id']) && ctype_digit((string)$_GET['archive_id'])) { header('Location: proje_islem.php?status_id='.(int)$_GET['archive_id'].'&status=arsiv'); exit(); }

if (isset($_GET['duplicate_id']) && ctype_digit((string)$_GET['duplicate_id'])) {
    $stmt=$db->prepare('SELECT * FROM projeler WHERE id=?');$stmt->execute([(int)$_GET['duplicate_id']]);$p=$stmt->fetch(PDO::FETCH_ASSOC);
    if($p){
        $ins=$db->prepare('INSERT INTO projeler (proje_adi,kisa_aciklama,icerik,canli_link,github_link,kapak_gorseli,durum) VALUES (?,?,?,?,?,?,?)');
        $ins->execute([($p['proje_adi']??'Proje').' - Kopya',$p['kisa_aciklama']??'',$p['icerik']??'',$p['canli_link']??'',$p['github_link']??'',$p['kapak_gorseli']??'','arsiv']);
        $newId=(int)$db->lastInsertId();
        portfoyKategoriKaydet($db,$newId,$p['portfoy_kategorisi']??null);
        foreach(ebbGalleryRows($db,'project',(int)$p['id']) as $i=>$g){$st=$db->prepare('INSERT INTO proje_gorselleri (proje_id,dosya_adi,sira) VALUES (?,?,?)');$st->execute([$newId,$g['dosya_adi'],$i]);}
    }
    header('Location: proje.php?durum=kopyalandi');exit();
}

if (isset($_POST['proje_adi'])) {
    $proje_adi=trim((string)($_POST['proje_adi']??''));
    $kisa_aciklama=trim((string)($_POST['kisa_aciklama']??''));
    $icerik=(string)($_POST['icerik']??'');
    $canli_link=trim((string)($_POST['canli_link']??''));
    $github_link=trim((string)($_POST['github_link']??''));
    $proje_id=!empty($_POST['proje_id'])?(int)$_POST['proje_id']:null;
    $submitAction=(string)($_POST['submit_action']??'arsiv');
    // Durum menüsünde seçilen değer kullanılır; seçim yapılmazsa güvenli varsayılan ARŞİV'dir.
    $durum=normalizeProjectStatus($submitAction);
    if($canli_link!==''&&!filter_var($canli_link,FILTER_VALIDATE_URL))$canli_link='';
    if($github_link!==''&&!filter_var($github_link,FILTER_VALIDATE_URL))$github_link='';
    if($proje_adi===''){header('Location: proje.php?durum=eksik');exit();}

    $kapak_gorseli=$proje_id&&isset($_POST['eski_gorsel'])?basename((string)$_POST['eski_gorsel']):'';
    if(isset($_FILES['kapak_gorseli'])&&$_FILES['kapak_gorseli']['error']===UPLOAD_ERR_OK){
        $allowed=['jpg','jpeg','png','webp'];$max=5*1024*1024;$name=$_FILES['kapak_gorseli']['name'];$tmp=$_FILES['kapak_gorseli']['tmp_name'];$size=(int)$_FILES['kapak_gorseli']['size'];$ext=strtolower(pathinfo($name,PATHINFO_EXTENSION));
        if(!in_array($ext,$allowed,true)){header('Location: proje.php?durum=gecersiz_dosya');exit();}
        if($size>$max){header('Location: proje.php?durum=dosya_buyuk');exit();}
        $new='proje_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
        if(move_uploaded_file($tmp,$imageDir.'/'.$new))$kapak_gorseli=$new;
    }

    if($proje_id){
        $stmt=$db->prepare('UPDATE projeler SET proje_adi=?,kisa_aciklama=?,icerik=?,canli_link=?,github_link=?,kapak_gorseli=?,durum=? WHERE id=?');
        $stmt->execute([$proje_adi,$kisa_aciklama,$icerik,$canli_link,$github_link,$kapak_gorseli,$durum,$proje_id]);
        $savedId=$proje_id;
    } else {
        $stmt=$db->prepare('INSERT INTO projeler (proje_adi,kisa_aciklama,icerik,canli_link,github_link,kapak_gorseli,durum) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$proje_adi,$kisa_aciklama,$icerik,$canli_link,$github_link,$kapak_gorseli,$durum]);
        $savedId=(int)$db->lastInsertId();
    }
    if(array_key_exists('portfoy_kategorisi',$_POST)) portfoyKategoriKaydet($db,$savedId,$_POST['portfoy_kategorisi']);
    if(isset($_FILES['ek_gorseller'])) ebbSaveGalleryUploads($db,'project',$savedId,$_FILES['ek_gorseller'],$imageDir);
    $msg=$durum==='yayinda'?'yayinda':($proje_id?'guncellendi':'ok');
    header('Location: proje.php?durum='.$msg);exit();
}

if (isset($_GET['sil_id'])&&ctype_digit((string)$_GET['sil_id'])){
    $id=(int)$_GET['sil_id'];
    ebbDeleteGalleryForOwner($db,'project',$id,$imageDir);
    $stmt=$db->prepare('SELECT kapak_gorseli FROM projeler WHERE id=?');$stmt->execute([$id]);$cover=basename((string)$stmt->fetchColumn());
    $del=$db->prepare('DELETE FROM projeler WHERE id=?');$del->execute([$id]);
    if($cover&&is_file($imageDir.'/'.$cover))@unlink($imageDir.'/'.$cover);
    header('Location: proje.php?durum=silindi');exit();
}
header('Location: proje.php');
