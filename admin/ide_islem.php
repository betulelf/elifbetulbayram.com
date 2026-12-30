<?php
session_start();
if (empty($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) { header('Location: login.php'); exit; }
require_once 'db.php';

// ==========================================
// 1. VERİ EKLEME İŞLEMİ
// ==========================================
if (isset($_POST['ide_kaydet'])) {
    $ide_adi      = isset($_POST['ide_adi']) ? trim($_POST['ide_adi']) : '';
    $ide_seviyesi = isset($_POST['ide_seviyesi']) ? trim($_POST['ide_seviyesi']) : '';
    $ide_ikon     = isset($_POST['ide_ikon']) ? trim($_POST['ide_ikon']) : '';

    if (!empty($ide_adi) && !empty($ide_seviyesi)) {
        
        $kaydet = $db->prepare("INSERT INTO kullanilan_ideler (ide_adi, ide_seviyesi, ide_ikon) VALUES (?, ?, ?)");
        $ekle = $kaydet->execute([$ide_adi, $ide_seviyesi, $ide_ikon]);

        if ($ekle) {
            header("Location: ide_yonetimi.php?durum=ok");
            exit();
        } else {
            header("Location: ide_yonetimi.php?durum=hata");
            exit();
        }
    }
}

// ==========================================
// 2. VERİ SİLME İŞLEMİ
// ==========================================
if (isset($_GET['sil_id'])) {
    $sil_id = intval($_GET['sil_id']);

    $sil = $db->prepare("DELETE FROM kullanilan_ideler WHERE id = ?");
    $durum = $sil->execute([$sil_id]);

    if ($durum) {
        header("Location: ide_yonetimi.php?durum=silindi");
        exit();
    } else {
        header("Location: ide_yonetimi.php?durum=silme_hatasi");
        exit();
    }
}
?>