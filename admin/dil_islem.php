<?php
require_once 'db.php';

// ==========================================
// 1. VERİ EKLEME İŞLEMİ (POST GELDİYSE)
// ==========================================
if (isset($_POST['dil_kaydet'])) {
    $dil_adi = isset($_POST['dil_adi']) ? trim($_POST['dil_adi']) : '';
    $dil_seviyesi = isset($_POST['dil_seviyesi']) ? trim($_POST['dil_seviyesi']) : '';

    if (!empty($dil_adi) && !empty($dil_seviyesi)) {
        // Güvenli şekilde veri tabanına hazırlayıp ekliyoruz
        $kaydet = $db->prepare("INSERT INTO yabanci_diller (dil_adi, dil_seviyesi) VALUES (?, ?)");
        $ekle = $kaydet->execute([$dil_adi, $dil_seviyesi]);

        if ($ekle) {
            header("Location: dil_yonetimi.php?durum=ok");
            exit();
        } else {
            header("Location: dil_yonetimi.php?durum=hata");
            exit();
        }
    }
}

// ==========================================
// 2. VERİ SİLME İŞLEMİ (GET İLE SIL_ID GELDİYSE)
// ==========================================
if (isset($_GET['sil_id'])) {
    $sil_id = intval($_GET['sil_id']);

    $sil = $db->prepare("DELETE FROM yabanci_diller WHERE id = ?");
    $durum = $sil->execute([$sil_id]);

    if ($durum) {
        header("Location: dil_yonetimi.php?durum=silindi");
        exit();
    } else {
        header("Location: dil_yonetimi.php?durum=silme_hatasi");
        exit();
    }
}