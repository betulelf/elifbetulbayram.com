<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) { header('Location: login.php'); exit; }
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/site_ayar_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: hakkimda.php'); exit; }
$id=1;
$baslik=trim($_POST['baslik']??'');
$icerik=$_POST['icerik']??'';
$allowed=['arsiv','taslak','yapim_asamasinda','yayinda'];
$durum=$_POST['durum']??'arsiv'; if(!in_array($durum,$allowed,true))$durum='arsiv';
try{
  $q=$db->prepare("UPDATE hakkimda_icerik SET baslik=:baslik,icerik=:icerik,durum=:durum WHERE id=:id");
  $q->execute([':baslik'=>$baslik,':icerik'=>$icerik,':durum'=>$durum,':id'=>$id]);
  $settings=siteAyarlariOku();
  $settings['hakkimda_profil_goster']=isset($_POST['hakkimda_profil_goster']);
  $settings['blog_sidebar_profil_goster']=isset($_POST['blog_sidebar_profil_goster']);
  $profil=siteGorseliYukle('profil_resmi','profil'); if($profil)$settings['profil_resmi']=$profil;
  if(!siteAyarlariYaz($settings)) throw new RuntimeException('Profil ayarları kaydedilemedi.');
  header('Location: hakkimda.php?durum=basarili'); exit;
}catch(Throwable $e){ header('Location: hakkimda.php?durum=hata&mesaj='.urlencode($e->getMessage())); exit; }
