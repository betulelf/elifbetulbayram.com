<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/site_ayar_helpers.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: site_ayarlari.php');
    exit;
}

$settings = siteAyarlariOku();
try {
    $settings['profil_goster'] = isset($_POST['profil_goster']);
    $settings['hero_lokasyon_goster'] = isset($_POST['hero_lokasyon_goster']);
    $settings['iletisim_email_goster'] = isset($_POST['iletisim_email_goster']);
    $settings['iletisim_telefon_goster'] = isset($_POST['iletisim_telefon_goster']);
    $settings['iletisim_lokasyon_goster'] = isset($_POST['iletisim_lokasyon_goster']);
    $settings['sosyal_github_goster'] = isset($_POST['sosyal_github_goster']);
    $settings['sosyal_instagram_goster'] = isset($_POST['sosyal_instagram_goster']);
    $settings['sosyal_upwork_goster'] = isset($_POST['sosyal_upwork_goster']);
    $settings['sosyal_armut_goster'] = isset($_POST['sosyal_armut_goster']);
    foreach (['hero_ust_metin','hero_isim','hero_vurgu','hero_alt_metin','hero_aciklama','hero_lokasyon','hero_buton_1','iletisim_email','iletisim_telefon','iletisim_lokasyon','sosyal_github','sosyal_instagram','sosyal_upwork','sosyal_armut'] as $key) {
        if (isset($_POST[$key])) $settings[$key] = trim((string)$_POST[$key]);
    }
    $profil = siteGorseliYukle('profil_resmi', 'profil');
    $arka = siteGorseliYukle('arka_plan_resmi', 'arka-plan');
    $loginGorseli = siteGorseliYukle('admin_login_gorseli', 'admin-login');
    if ($profil) $settings['profil_resmi'] = $profil;
    if ($arka) $settings['arka_plan_resmi'] = $arka;
    if ($loginGorseli) $settings['admin_login_gorseli'] = $loginGorseli;
    if (isset($_POST['arka_plan_sil'])) $settings['arka_plan_resmi'] = '';

    // Yönetici hesabı bilgileri yalnızca mevcut şifre doğrulandığında değiştirilir.
    $mevcutKullanici = trim((string)($_POST['mevcut_kullanici_adi'] ?? ''));
    $mevcutSifre = trim((string)($_POST['mevcut_sifre'] ?? ''));
    $yeniKullanici = trim((string)($_POST['yeni_kullanici_adi'] ?? ''));
    $yeniSifre = trim((string)($_POST['yeni_sifre'] ?? ''));
    $yeniSifreTekrar = trim((string)($_POST['yeni_sifre_tekrar'] ?? ''));
    $hesapDegisikligi = $yeniKullanici !== '' || $yeniSifre !== '' || $yeniSifreTekrar !== '';

    if ($hesapDegisikligi) {
        if ($mevcutKullanici === '' || $mevcutSifre === '') {
            throw new RuntimeException('Kullanıcı bilgilerini değiştirmek için mevcut kullanıcı adı ve şifre zorunludur.');
        }
        $q = $db->prepare('SELECT * FROM admin_kullanicilar WHERE kullanici_adi = ? LIMIT 1');
        $q->execute([$mevcutKullanici]);
        $admin = $q->fetch(PDO::FETCH_ASSOC);
        if (!$admin || trim((string)$admin['sifre']) !== $mevcutSifre) {
            throw new RuntimeException('Mevcut kullanıcı adı veya şifre doğru değil.');
        }
        if ($yeniSifre !== $yeniSifreTekrar) {
            throw new RuntimeException('Yeni şifre ve tekrarı birbiriyle eşleşmiyor.');
        }
        $sonKullanici = $yeniKullanici !== '' ? $yeniKullanici : $mevcutKullanici;
        $sonSifre = $yeniSifre !== '' ? $yeniSifre : $mevcutSifre;
        $u = $db->prepare('UPDATE admin_kullanicilar SET kullanici_adi = ?, sifre = ? WHERE id = ?');
        $u->execute([$sonKullanici, $sonSifre, $admin['id']]);
        $_SESSION['admin_username'] = $sonKullanici;
    }

    if (!siteAyarlariYaz($settings)) throw new RuntimeException('Ayarlar kaydedilemedi.');
    header('Location: site_ayarlari.php?durum=basarili');
} catch (Throwable $e) {
    header('Location: site_ayarlari.php?durum=hata&mesaj=' . urlencode($e->getMessage()));
}
exit;
