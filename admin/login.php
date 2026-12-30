<?php
// 1. Önce oturumu başlatıyoruz
session_start();
require_once __DIR__ . '/db.php';

$hata_mesaji = "";
require_once __DIR__ . '/site_ayar_helpers.php';
$siteAyar = siteAyarlariOku();
$loginGorseli = trim((string)($siteAyar['admin_login_gorseli'] ?? 'images/site-settings/lupitto-login.jpg'));
if ($loginGorseli === '') $loginGorseli = 'images/site-settings/lupitto-login.jpg';

// Giriş butonuna basıldı mı kontrol ediyoruz
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['giris_yap'])) {
    $kullanici = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre'] ?? '');

    if (!empty($kullanici) && !empty($sifre)) {
        // Veritabanında bu kullanıcı var mı diye bakıyoruz
        $sorgu = $db->prepare("SELECT * FROM admin_kullanicilar WHERE kullanici_adi = ?");
        $sorgu->execute([$kullanici]);
        $user = $sorgu->fetch(PDO::FETCH_ASSOC);

        // Şifre kontrolü
        if ($user && $sifre === trim($user['sifre'])) {
            $_SESSION['admin_login'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['kullanici_adi'];

            header("Location: admin.php");
            exit();
        } else {
            $hata_mesaji = "❌ Kullanıcı adı veya şifre hatalı!";
        }
    } else {
        $hata_mesaji = "⚠️ Lütfen tüm alanları doldurun!";
    }
}
?>

<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Yönetici Girişi | Elif Betül Bayram</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="admin-login-liquid.css?v=9">
<script defer src="admin-login.js?v=9"></script>
</head>
<body class="login-body">
<main class="login-page">
  <header class="login-header"><a class="login-wordmark" href="../index.php">elifbetulbayram<span>.com</span></a><a class="login-return" href="../index.php"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><span>Siteye dön</span></a></header>
  <section class="login-shell" aria-labelledby="login-title">
    <div class="login-visual"><img src="<?= htmlspecialchars($loginGorseli,ENT_QUOTES,'UTF-8') ?>?v=<?= @filemtime(__DIR__.'/'.$loginGorseli) ?: time() ?>" alt="Yönetici giriş görseli"></div>
    <div class="login-panel">
      <div class="login-card">
        <div class="login-symbol" aria-hidden="true"><i class="fa-solid fa-lock"></i></div>
        <h1 id="login-title">Yönetici girişi</h1>
        <p class="login-subtitle">Yönetim paneline erişmek için giriş yap.</p>
        <?php if(!empty($hata_mesaji)):?><div class="error-msg" role="alert"><?=htmlspecialchars($hata_mesaji,ENT_QUOTES,'UTF-8')?></div><?php endif;?>
        <form action="login.php" method="POST">
          <div class="input-group"><label for="username">Kullanıcı adı</label><input id="username" type="text" name="kullanici_adi" required autocomplete="username" placeholder="Kullanıcı adın"></div>
          <div class="input-group"><label for="password">Şifre</label><div class="password-field"><input id="password" type="password" name="sifre" required autocomplete="current-password" placeholder="Şifren"><button class="password-toggle" type="button" aria-label="Şifreyi göster" aria-pressed="false" data-password-toggle hidden><i class="fa-regular fa-eye" aria-hidden="true"></i><span class="show-label">Göster</span></button></div></div>
          <button type="submit" name="giris_yap" class="btn-submit">Giriş yap <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
        </form>
      </div>
    </div>
  </section>
  <footer class="login-footer">© <?=date('Y')?> Elif Betül Bayram</footer>
</main>
</body></html>
