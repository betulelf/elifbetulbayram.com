<?php
require_once 'db.php';

// ==========================================
// 1. VERİ EKLEME İŞLEMİ
// ==========================================
if (isset($_POST['prog_dil_kaydet'])) {
    $dil_adi      = isset($_POST['dil_adi']) ? trim($_POST['dil_adi']) : '';
    $dil_seviyesi = isset($_POST['dil_seviyesi']) ? trim($_POST['dil_seviyesi']) : '';
    $dil_ikon     = isset($_POST['dil_ikon']) ? trim($_POST['dil_ikon']) : '';

    if (!empty($dil_adi) && !empty($dil_seviyesi)) {
        
        $kaydet = $db->prepare("INSERT INTO programlama_diller (dil_adi, dil_seviyesi, dil_ikon) VALUES (?, ?, ?)");
        $ekle = $kaydet->execute([$dil_adi, $dil_seviyesi, $dil_ikon]);

        if ($ekle) {
            header("Location: programlama_dilleri.php?durum=ok");
            exit();
        } else {
            header("Location: programlama_dilleri.php?durum=hata");
            exit();
        }
    }
}

// ==========================================
// 2. VERİ SİLME İŞLEMİ
// ==========================================
if (isset($_GET['sil_id'])) {
    $sil_id = intval($_GET['sil_id']);

    $sil = $db->prepare("DELETE FROM programlama_diller WHERE id = ?");
    $durum = $sil->execute([$sil_id]);

    if ($durum) {
        header("Location: programlama_dilleri.php?durum=silindi");
        exit();
    } else {
        header("Location: programlama_dilleri.php?durum=silme_hatasi");
        exit();
    }
}
?>