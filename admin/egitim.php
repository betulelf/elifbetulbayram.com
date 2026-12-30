<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/db.php';
if (!isset($db)) {
    die("Veritabanı bağlantısı kurulamadı. admin/db.php dosyasını kontrol et.");
}

// Yayın durumunu kalıcı tutmak için sütun varsa kullan; yoksa güvenli biçimde oluşturmaya çalış.
$yayindaDestegi = true;
try {
    $kolon = $db->query("SHOW COLUMNS FROM egitim_bilgileri LIKE 'yayinda'")->fetch(PDO::FETCH_ASSOC);
    if (!$kolon) {
        $db->exec("ALTER TABLE egitim_bilgileri ADD COLUMN yayinda TINYINT(1) NOT NULL DEFAULT 1");
    }
} catch (Throwable $e) {
    $yayindaDestegi = false;
}





$hata_mesaji = "";
$basari_mesaji = "";

// Yeni eğitim kaydı ekleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['egitim_kaydet'])) {
    $yil = trim($_POST['yil'] ?? '');
    $derece = trim($_POST['derece'] ?? '');
    $kurum = trim($_POST['kurum'] ?? '');
    $bolum = trim($_POST['bolum'] ?? '');
    $durum = trim($_POST['durum'] ?? '');
    $notlar = trim($_POST['notlar'] ?? '');

    if (!empty($yil) && !empty($derece) && !empty($kurum)) {
        $sorgu = $db->prepare("INSERT INTO egitim_bilgileri (yil, derece, kurum, bolum, durum, notlar) VALUES (?, ?, ?, ?, ?, ?)");
        $kayit = $sorgu->execute([$yil, $derece, $kurum, $bolum, $durum, $notlar]);

        if ($kayit) {
            header("Location: egitim.php?durum=ok");
            exit();
        } else {
            $hata_mesaji = "❌ Eğitim bilgisi kaydedilirken bir hata oluştu.";
        }
    } else {
        $hata_mesaji = "⚠️ Lütfen yıl, derece ve kurum alanlarını doldurun.";
    }
}

// Eğitim kaydı güncelleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['egitim_guncelle'])) {
    $id = (int)($_POST['id'] ?? 0);
    $yil = trim($_POST['yil'] ?? '');
    $derece = trim($_POST['derece'] ?? '');
    $kurum = trim($_POST['kurum'] ?? '');
    $bolum = trim($_POST['bolum'] ?? '');
    $durum = trim($_POST['durum'] ?? '');
    $notlar = trim($_POST['notlar'] ?? '');

    if ($id > 0 && $yil !== '' && $derece !== '' && $kurum !== '') {
        $sorgu = $db->prepare("UPDATE egitim_bilgileri SET yil=?, derece=?, kurum=?, bolum=?, durum=?, notlar=? WHERE id=?");
        $sorgu->execute([$yil, $derece, $kurum, $bolum, $durum, $notlar, $id]);
        header("Location: egitim.php?durum=guncellendi");
        exit();
    }
    $hata_mesaji = "⚠️ Güncelleme için yıl, derece ve kurum alanları zorunludur.";
}

// Eğitim kaydını yayına al / yayından kaldır
if (isset($_GET['yayin_id']) && $yayindaDestegi) {
    $yayin_id = (int) $_GET['yayin_id'];
    $sorgu = $db->prepare("UPDATE egitim_bilgileri SET yayinda = IF(yayinda = 1, 0, 1) WHERE id = ?");
    $sorgu->execute([$yayin_id]);
    header("Location: egitim.php?durum=yayin");
    exit();
}

// Eğitim kaydı silme
if (isset($_GET['sil_id'])) {
    $sil_id = (int) $_GET['sil_id'];
    $sil_sorgu = $db->prepare("DELETE FROM egitim_bilgileri WHERE id = ?");
    $sil_durum = $sil_sorgu->execute([$sil_id]);

    if ($sil_durum) {
        header("Location: egitim.php?durum=silindi");
        exit();
    }
}

if (isset($_GET['durum'])) {
    if ($_GET['durum'] === 'ok') $basari_mesaji = "✅ Eğitim bilgisi başarıyla eklendi.";
    if ($_GET['durum'] === 'silindi') $basari_mesaji = "🗑️ Eğitim bilgisi başarıyla silindi.";
    if ($_GET['durum'] === 'guncellendi') $basari_mesaji = "✅ Eğitim bilgisi başarıyla güncellendi.";
    if ($_GET['durum'] === 'yayin') $basari_mesaji = "✅ Eğitim bilgisinin yayın durumu güncellendi.";
}

$egitimler_sorgu = $db->query("SELECT * FROM egitim_bilgileri ORDER BY id DESC");
$egitimler = $egitimler_sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>EBB | Eğitim Bilgileri Yönetimi</title>
<link rel="stylesheet" href="panel.css?v=42">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
<style>
:root{--nav:#132235;--pink:#415873;--pink2:#3a506a;--ink:#142033;--muted:#667085;--line:#e7eaf0;--soft:#f6f8fb;--green:#067647}
*{box-sizing:border-box}body{margin:0;background:#f4f7f8;color:var(--ink);font-family:Inter,Arial,sans-serif}.main-content{max-width:1500px;margin:auto;padding:28px}.edu-head{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:20px}.edu-title-wrap{display:flex;gap:15px;align-items:center}.edu-bigicon{width:62px;height:62px;border-radius:17px;background:#e3ebf4;color:#3a526e;display:grid;place-items:center;font-size:27px}.edu-head h1{margin:0 0 5px;font-size:28px}.edu-head p{margin:0;color:var(--muted)}.edu-add{border:0;border-radius:11px;padding:13px 20px;background:linear-gradient(135deg,#59728f,#425b77);color:#fff;font-weight:800;cursor:pointer;box-shadow:0 10px 24px #6c819a3a}.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px}.stat{background:#fff;border:1px solid var(--line);border-radius:14px;padding:17px;display:flex;gap:14px;align-items:center}.stat i{width:40px;height:40px;border-radius:11px;display:grid;place-items:center;background:#e8eef5;color:#4a607a}.stat:nth-child(2) i{background:#eafaf1;color:#12a15d}.stat b{display:block;font-size:20px}.stat span{color:var(--muted);font-size:13px}.tools{display:flex;justify-content:space-between;gap:15px;margin-bottom:16px}.search{position:relative;flex:1}.search i{position:absolute;left:14px;top:14px;color:#7a8699}.search input,.sort{width:100%;border:1px solid var(--line);background:#fff;border-radius:11px;padding:13px 15px}.search input{padding-left:40px}.sort{max-width:280px}.edu-list{display:grid;gap:13px}.edu-item{background:#fff;border:1px solid var(--line);border-radius:15px;padding:19px 20px;display:grid;grid-template-columns:1fr auto;gap:18px;align-items:center;box-shadow:0 8px 24px rgba(15,23,42,.035)}.edu-main{display:flex;gap:15px;min-width:0}.edu-icon{width:50px;height:50px;flex:0 0 50px;border-radius:50%;display:grid;place-items:center;background:#e4edf6;color:#3a526e;font-size:20px}.edu-item h3{margin:0 0 4px}.edu-sub{margin:0 0 6px;font-weight:700}.edu-meta{color:#667085;font-size:14px}.edu-notes{color:#667085;margin:8px 0 0}.status{display:inline-block;margin-left:8px;border-radius:999px;padding:5px 9px;font-size:12px;background:#dcfae6;color:var(--green)}.status.off{background:#f2f4f7;color:#667085}.actions{display:flex;gap:8px;align-items:center}.btn{border:1px solid #dfe4ec;background:#fff;border-radius:10px;padding:10px 13px;color:#172033;text-decoration:none;cursor:pointer;font-weight:700;white-space:nowrap}.btn:hover{border-color:#9caec4}.btn.danger{color:#d92d20;border-color:#ffd1d1}.btn.toggle{background:#f0f4f9}.alert{margin-bottom:18px;padding:13px 16px;border-radius:11px}.alert-success{background:#ecfdf3;color:#067647}.alert-error{background:#fff1f0;color:#b42318}
.drawer-backdrop,.modal{position:fixed;inset:0;background:rgba(8,16,29,.58);backdrop-filter:blur(5px);opacity:0;pointer-events:none;transition:.2s;z-index:60}.drawer-backdrop.open,.modal.open{opacity:1;pointer-events:auto}.drawer{position:fixed;right:0;top:0;height:100vh;width:min(410px,94vw);background:#fff;z-index:70;transform:translateX(105%);transition:.25s;box-shadow:-25px 0 70px rgba(0,0,0,.18);overflow:auto}.drawer.open{transform:none}.drawer-head,.modal-head{display:flex;justify-content:space-between;align-items:center;padding:20px 22px;border-bottom:1px solid var(--line)}.drawer-head h3,.modal-head h3{margin:0}.x{border:0;background:transparent;font-size:21px;cursor:pointer}.tabs{display:grid;grid-template-columns:1fr 1fr;gap:5px;padding:16px 22px 0}.tab{padding:11px;border:1px solid var(--line);background:#f8fafc;border-radius:9px;font-weight:700}.tab.active{background:var(--pink);color:#fff;border-color:var(--pink)}.form{padding:18px 22px}.form label{display:block;font-weight:700;font-size:13px;margin:0 0 15px}.form input,.form select,.form textarea{width:100%;margin-top:7px;border:1px solid #d7dce4;border-radius:9px;padding:12px;background:#fff}.form-actions{display:grid;grid-template-columns:1fr 1.5fr;gap:10px;margin-top:18px}.save{border:0;background:linear-gradient(135deg,#59728f,#405974);color:#fff;border-radius:10px;padding:13px;font-weight:800}.preview-form{border:1px solid var(--line);background:#fff;border-radius:10px;font-weight:800}.modal{display:grid;place-items:center;padding:22px;z-index:1200}.modal-card{width:min(850px,96vw);max-height:90vh;overflow:auto;background:#fff;border-radius:18px;box-shadow:0 30px 90px rgba(0,0,0,.3)}.device-tabs{display:flex;gap:8px}.device-tabs button{border:1px solid var(--line);border-radius:9px;padding:9px 13px;background:#f8fafc}.device-tabs button.active{background:var(--pink);color:#fff}.preview-stage{margin:18px;background:linear-gradient(135deg,#f0f4f9,#f5f7fb);padding:28px;border-radius:14px}.site-card{max-width:650px;margin:auto;background:#fff;border:1px solid var(--line);border-radius:15px;padding:26px}.timeline{border-left:2px solid #c7d5e5;margin:18px 0 0 12px;padding-left:30px;position:relative}.timeline:before{content:'';position:absolute;left:-7px;top:19px;width:12px;height:12px;border-radius:50%;background:#5a7290}.modal-foot{padding:14px 18px;border-top:1px solid var(--line);display:flex;justify-content:space-between;color:#667085;font-size:13px}.empty{background:#fff;padding:30px;border-radius:14px;text-align:center;color:#667085}
@media(max-width:1050px){.edu-item{grid-template-columns:1fr}.actions{flex-wrap:wrap}.stats{grid-template-columns:1fr}.tools{flex-direction:column}.sort{max-width:none}}@media(max-width:650px){.main-content{padding:18px}.edu-head{align-items:flex-start}.edu-head p{font-size:13px}.edu-add{padding:11px}.device-tabs{display:none}.preview-stage{margin:10px;padding:12px}.form-actions{grid-template-columns:1fr}}

/* ===== EBB approved admin navbar — keep this structure unchanged ===== */
.ebb-topbar{margin:22px 32px 0;background:#1d2a3a;color:#fff;border-radius:20px;padding:16px 22px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 14px 35px rgba(15,23,42,.13);position:relative;z-index:50}
.ebb-topbar-left,.ebb-topbar-right{display:flex;align-items:center;gap:16px}.ebb-back{display:flex;align-items:center;gap:10px;border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.07);padding:13px 18px;border-radius:13px;color:#fff;font-weight:800}.ebb-sep{height:34px;width:1px;background:rgba(255,255,255,.18)}.ebb-topbar-left strong{font-size:20px}.ebb-site-btn{display:flex;gap:9px;align-items:center;background:linear-gradient(90deg,#40556e,#687f98);color:#fff;padding:14px 20px;border-radius:13px;font-weight:800;box-shadow:0 8px 24px rgba(92,116,145,.22)}.ebb-menu-btn{width:48px;height:48px;border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.06);color:#fff;border-radius:13px;font-size:21px;cursor:pointer}.ebb-avatar{width:50px;height:50px;border-radius:50%;object-fit:cover;border:2px solid #40556e;padding:2px}
.ebb-menu-overlay{position:fixed;inset:0;background:rgba(15,23,42,.43);backdrop-filter:blur(3px);opacity:0;visibility:hidden;transition:.22s;z-index:900}.ebb-menu-overlay.open{opacity:1;visibility:visible}.ebb-side-menu{position:fixed;right:0;top:0;width:min(460px,92vw);height:100vh;background:linear-gradient(180deg,#101d30,#181026);color:#fff;z-index:901;transform:translateX(102%);transition:transform .25s ease;padding:32px;display:flex;flex-direction:column;overflow-y:auto}.ebb-side-menu.open{transform:translateX(0)}.ebb-side-head{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:1px solid rgba(255,255,255,.12);padding-bottom:24px}.ebb-logo{font-family:Georgia,serif;font-style:italic;font-weight:900;font-size:42px;color:#516b86}.ebb-side-head strong{display:block;font-size:21px}.ebb-side-head small{display:block;color:#aeb8c8;margin-top:4px}.ebb-side-close{width:52px;height:52px;border-radius:50%;border:1px solid rgba(255,255,255,.2);background:transparent;color:#fff;font-size:34px;cursor:pointer}.ebb-side-nav{display:flex;flex-direction:column;gap:8px;padding:25px 0}.ebb-side-nav a{display:flex;align-items:center;gap:18px;padding:15px 18px;border-radius:14px;color:#f8fafc;font-size:18px;font-weight:800}.ebb-side-nav a i{width:22px;color:#516b86}.ebb-side-nav a.active,.ebb-side-nav a:hover{background:linear-gradient(90deg,rgba(92,116,145,.28),rgba(119,142,168,.22))}.ebb-side-foot{margin-top:auto;border-top:1px solid rgba(255,255,255,.12);padding-top:20px;display:grid;gap:12px}.ebb-side-foot a{border:1px solid rgba(255,255,255,.17);padding:15px;border-radius:13px;text-align:center;color:#fff;font-weight:800}.ebb-side-foot .logout{border-color:rgba(244,63,94,.35);color:#ffd5df}
body.modal-lock{overflow:hidden}
/* Preview opened from add/edit modal: keep form beneath and blur it. */
.edu-form-modal.preview-under{filter:blur(3px);pointer-events:none;}
.edu-form-modal.preview-under .edu-form-card{opacity:.72;}


/* Education add/edit is a centered modal, never a right drawer. */
.edu-form-modal{position:fixed;inset:0;background:rgba(15,23,42,.48);backdrop-filter:blur(7px);z-index:800;display:flex;align-items:center;justify-content:center;padding:24px;opacity:0;visibility:hidden;transition:.2s}.edu-form-modal.open{opacity:1;visibility:visible}.edu-form-card{position:relative!important;inset:auto!important;transform:none!important;width:min(820px,96vw)!important;max-height:none;overflow:visible;background:#fff;border-radius:18px;box-shadow:0 28px 80px rgba(15,23,42,.28);padding:0!important}.edu-form-card .drawer-head{background:#fff;padding:18px 22px 12px;border-bottom:0}.edu-form-card .tabs{display:none}.edu-form-card .form{padding:8px 22px 20px;display:grid;grid-template-columns:1fr 1fr;gap:14px 18px}.edu-form-card .form label{margin:0}.edu-form-card .form label:nth-of-type(5){grid-column:1}.edu-form-card .form label:nth-of-type(6){grid-column:1/-1}.edu-form-card .form textarea{height:88px;resize:none}.edu-form-card .form-actions{grid-column:1/-1;display:flex;justify-content:space-between;align-items:center;margin-top:2px}.edu-form-card .preview-form{min-width:130px;padding:13px 18px}.edu-form-card .save{min-width:220px;padding:13px 20px}.edu-form-card .drawer-head h3{font-size:20px}.edu-form-card .drawer-head h3:after{content:"Eğitim geçmişine yeni bir kayıt ekleyin.";display:block;margin:4px 0 0 31px;color:#667085;font-size:12px;font-weight:500}

/* Real public-site iframe preview */
.live-preview-card{width:min(1180px,96vw);max-height:92vh;overflow:hidden}.live-frame-wrap{background:#eef2f7;padding:18px;height:68vh;display:flex;justify-content:center;overflow:hidden}.live-frame-wrap iframe{display:block;width:100%;height:100%;border:0;border-radius:14px;background:#fff;box-shadow:0 8px 28px rgba(15,23,42,.12);transition:width .2s ease}
@media(max-width:700px){.ebb-topbar{margin:10px;padding:12px 14px}.ebb-back span,.ebb-site-btn span{display:none}.ebb-topbar-left strong{font-size:16px}.ebb-avatar{width:42px;height:42px}.ebb-side-menu{padding:24px 20px}.edu-form-modal{padding:10px;align-items:flex-start;overflow-y:auto}.edu-form-card{margin:10px 0;max-height:none}.edu-form-card .form{grid-template-columns:1fr}.edu-form-card .form label:nth-of-type(5),.edu-form-card .form label:nth-of-type(6),.edu-form-card .form-actions{grid-column:1}.edu-form-card .form-actions{flex-direction:column}.edu-form-card .preview-form,.edu-form-card .save{width:100%}}
</style>
<link rel="stylesheet" href="admin-liquid.css?v=9">
</head><body class="liquid-admin">
<header class="ebb-topbar">
  <div class="ebb-topbar-left">
    <a href="admin.php" class="ebb-back"><i class="fa-solid fa-arrow-left"></i><span>Panel</span></a>
    <span class="ebb-sep"></span><strong>Eğitimler</strong>
  </div>
  <div class="ebb-topbar-right">
    <a class="ebb-site-btn" href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i><span>Siteyi Görüntüle</span></a>
    <button type="button" class="ebb-menu-btn" id="ebbMenuOpen" aria-label="Menüyü aç"><i class="fa-solid fa-bars"></i></button>
    <span class="ebb-avatar admin-monogram" aria-label="Elif Betül Bayram">EB</span>
  </div>
</header>
<div class="ebb-menu-overlay" id="ebbMenuOverlay"></div>
<aside class="ebb-side-menu" id="ebbSideMenu" aria-hidden="true">
  <div class="ebb-side-head">
    <div><div class="ebb-logo">elifbetulbayram<span>.com</span></div><strong>Yönetim Paneli</strong><small>Elif Betül Bayram</small></div>
    <button type="button" id="ebbMenuClose" class="ebb-side-close" aria-label="Menüyü kapat">×</button>
  </div>
  <nav class="ebb-side-nav">
    <a href="admin.php"><i class="fa-solid fa-house"></i>Yönetim Paneli</a>
    <a href="proje.php"><i class="fa-solid fa-folder-open"></i>Projeler</a>
    <a href="blog.php"><i class="fa-solid fa-pen-nib"></i>Blog</a>
    <a href="fotograf_albumu.php"><i class="fa-solid fa-images"></i>Fotoğraf Albümü</a>
    <a href="hakkimda.php"><i class="fa-solid fa-user"></i>Hakkımda</a>
    <a class="active" href="egitim.php"><i class="fa-solid fa-graduation-cap"></i>Eğitimler</a>
    <a href="sertifika.php"><i class="fa-solid fa-certificate"></i>Sertifikalar</a>
    <a href="dil_yonetimi.php"><i class="fa-solid fa-language"></i>Diller</a>
    <a href="programlama_dilleri.php"><i class="fa-solid fa-code"></i>Teknik beceriler</a>
    <a href="ide_yonetimi.php"><i class="fa-solid fa-laptop-code"></i>Araçlar</a>
    <a href="site_ayarlari.php"><i class="fa-solid fa-gear"></i>Site Ayarları</a>
  </nav>
  <div class="ebb-side-foot">
    <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i>Siteyi Aç</a>
    <a class="logout" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i>Güvenli Çıkış</a>
  </div>
</aside>
<main class="main-content">
<?php if ($basari_mesaji): ?><div class="alert alert-success"><?= htmlspecialchars($basari_mesaji) ?></div><?php endif; ?><?php if ($hata_mesaji): ?><div class="alert alert-error"><?= htmlspecialchars($hata_mesaji) ?></div><?php endif; ?>
<section class="edu-head"><div class="edu-title-wrap"><div class="edu-bigicon"><i class="fa-solid fa-graduation-cap"></i></div><div><h1>Eğitim Bilgileri</h1><p>Eğitim geçmişini ekle, düzenle, önizle ve yayınla.</p></div></div><button class="edu-add" id="newEdu"><i class="fa-solid fa-plus"></i> &nbsp; Yeni Eğitim Ekle</button></section>
<?php $toplam=count($egitimler); $yayinda=0; foreach($egitimler as $e){ if(!$yayindaDestegi || !isset($e['yayinda']) || (int)$e['yayinda']===1)$yayinda++; } ?>
<section class="stats"><div class="stat"><i class="fa-regular fa-book-open"></i><div><b><?= $toplam ?></b><span>Toplam Eğitim</span></div></div><div class="stat"><i class="fa-solid fa-circle"></i><div><b><?= $yayinda ?></b><span>Yayında</span></div></div><div class="stat"><i class="fa-regular fa-eye"></i><div><b><?= $yayinda ?></b><span>Sitede Görünüyor</span></div></div></section>
<section class="tools"><div class="search"><i class="fa-solid fa-magnifying-glass"></i><input id="eduSearch" placeholder="Eğitim ara..."></div><select class="sort" id="eduSort"><option value="new">Eklenme tarihine göre (Yeni → Eski)</option><option value="old">Eklenme tarihine göre (Eski → Yeni)</option><option value="az">Kurum adına göre (A → Z)</option></select></section>
<section class="edu-list" id="eduList">
<?php foreach($egitimler as $egitim): $isOn=!$yayindaDestegi || !isset($egitim['yayinda']) || (int)$egitim['yayinda']===1; ?>
<article class="edu-item" data-id="<?= (int)$egitim['id'] ?>" data-name="<?= htmlspecialchars(mb_strtolower($egitim['kurum'].' '.$egitim['bolum'].' '.$egitim['derece'],'UTF-8'),ENT_QUOTES) ?>">
<div class="edu-main"><div class="edu-icon"><i class="fa-solid fa-graduation-cap"></i></div><div><h3><?= htmlspecialchars($egitim['kurum']) ?> <span class="status <?= $isOn?'':'off' ?>"><?= $isOn?'✓ Yayında':'Yayında değil' ?></span></h3><p class="edu-sub"><?= htmlspecialchars($egitim['bolum'] ?: 'Bölüm belirtilmedi') ?></p><div class="edu-meta"><?= htmlspecialchars($egitim['derece']) ?> &nbsp; • &nbsp; <?= htmlspecialchars($egitim['yil']) ?><?php if($egitim['durum']): ?> &nbsp; • &nbsp; <?= htmlspecialchars($egitim['durum']) ?><?php endif; ?></div><?php if($egitim['notlar']): ?><p class="edu-notes"><?= nl2br(htmlspecialchars($egitim['notlar'])) ?></p><?php endif; ?></div></div>
<div class="actions"><button class="btn preview-btn" data-egitim='<?= htmlspecialchars(json_encode($egitim,JSON_UNESCAPED_UNICODE),ENT_QUOTES,"UTF-8") ?>'><i class="fa-regular fa-eye"></i> Önizle</button><button class="btn edit-btn" data-egitim='<?= htmlspecialchars(json_encode($egitim,JSON_UNESCAPED_UNICODE),ENT_QUOTES,"UTF-8") ?>'><i class="fa-solid fa-pen"></i> Düzenle</button><?php if($yayindaDestegi): ?><a class="btn toggle" href="egitim.php?yayin_id=<?= (int)$egitim['id'] ?>"><i class="fa-solid fa-toggle-<?= $isOn?'on':'off' ?>"></i> <?= $isOn?'Yayından Kaldır':'Yayınla' ?></a><?php endif; ?><a class="btn danger" href="egitim.php?sil_id=<?= (int)$egitim['id'] ?>" onclick="return confirm('Bu eğitim bilgisini silmek istediğinize emin misiniz?')"><i class="fa-regular fa-trash-can"></i> Sil</a></div></article>
<?php endforeach; ?><?php if(!$egitimler): ?><div class="empty">Henüz kayıtlı eğitim bilgisi bulunmuyor.</div><?php endif; ?>
</section></main>
<div class="edu-form-modal" id="eduFormModal"><div class="edu-form-card" id="eduDrawer"><div class="drawer-head"><h3><i class="fa-solid fa-graduation-cap" style="color:#d71973"></i> <span id="drawerTitle">Yeni Eğitim Ekle</span></h3><button class="x" id="closeDrawer">×</button></div><div class="tabs" aria-hidden="true"><button class="tab active" id="addTab">Ekle</button><button class="tab" id="editTab">Düzenle</button></div><form class="form" id="eduForm" action="egitim.php" method="post"><input type="hidden" name="id" id="fId"><label>Yıl Aralığı<input name="yil" id="fYil" placeholder="Örn: 2023 – 2026" required></label><label>Öğrenim Derecesi<select name="derece" id="fDerece" required><option value="">Öğrenim derecesi seçin</option><option>İlkokul</option><option>Lise</option><option>Önlisans</option><option>Lisans</option><option>Yüksek Lisans</option><option>Doktora</option><option>Açık Öğretim</option></select></label><label>Okul / Kurum Adı<input name="kurum" id="fKurum" placeholder="Örn: İstanbul Üniversitesi" required></label><label>Bölüm Adı<input name="bolum" id="fBolum" placeholder="Örn: Bilgisayar Programcılığı"></label><label>Öğrenim Durumu<select name="durum" id="fDurum"><option value="">Durum seçin</option><option>Mezun Oldu</option><option>Devam Ediyor</option><option>Terk Etti</option></select></label><label>Notlar<textarea name="notlar" id="fNotlar" rows="5" placeholder="Eğitim hakkında kısa açıklama..."></textarea></label><div class="form-actions"><button type="button" class="preview-form" id="formPreview"><i class="fa-regular fa-eye"></i> Önizle</button><button class="save" id="saveBtn" type="submit" name="egitim_kaydet"><i class="fa-solid fa-floppy-disk"></i> Kaydet / Yayınla</button></div></form></div></div>
<div class="modal" id="previewModal"><div class="modal-card live-preview-card">
  <div class="modal-head">
    <div><h3><i class="fa-regular fa-eye" style="margin-right:9px"></i> Canlı Site Önizlemesi</h3><small style="color:#667085">Eğitim bilgin kendi sitedeki “Hakkımda” sayfasında bu şekilde görünecek.</small></div>
    <div class="device-tabs">
      <button type="button" class="active" data-width="100%"><i class="fa-solid fa-desktop"></i> Masaüstü</button>
      <button type="button" data-width="820px"><i class="fa-solid fa-tablet-screen-button"></i> Tablet</button>
      <button type="button" data-width="390px"><i class="fa-solid fa-mobile-screen"></i> Mobil</button>
    </div>
    <button class="x" id="closePreview">×</button>
  </div>
  <div class="live-frame-wrap"><iframe id="educationLiveFrame" src="../index.php#egitim" title="Canlı eğitim bölümü önizlemesi"></iframe></div>
  <div class="modal-foot"><span>Bu yalnızca bir önizlemedir. Kayıt işlemi yapıldığında değişiklikler sitede yayınlanacaktır.</span><button class="btn" id="closePreview2">Kapat</button></div>
</div></div>
<script>
const $=s=>document.querySelector(s), modal=$('#previewModal'), formModal=$('#eduFormModal');

function openForm(edit=false,e={}){
  formModal.classList.add('open');
  document.body.classList.add('modal-lock');
  $('#drawerTitle').textContent=edit?'Eğitim Bilgisini Düzenle':'Yeni Eğitim Ekle';
  $('#addTab').classList.toggle('active',!edit); $('#editTab').classList.toggle('active',edit);
  $('#fId').value=e.id||''; $('#fYil').value=e.yil||''; $('#fDerece').value=e.derece||'';
  $('#fKurum').value=e.kurum||''; $('#fBolum').value=e.bolum||''; $('#fDurum').value=e.durum||'';
  $('#fNotlar').value=e.notlar||'';
  $('#saveBtn').name=edit?'egitim_guncelle':'egitim_kaydet';
  $('#saveBtn').innerHTML=edit?'<i class="fa-solid fa-floppy-disk"></i> Değişiklikleri Kaydet':'<i class="fa-solid fa-floppy-disk"></i> Kaydet / Yayınla';
}
function closeForm(){ formModal.classList.remove('open'); document.body.classList.remove('modal-lock'); }
function openPreview(fromForm=false){
  if(fromForm && formModal.classList.contains('open')) formModal.classList.add('preview-under');
  modal.classList.add('open'); document.body.classList.add('modal-lock');
  const f=$('#educationLiveFrame'); f.src='../index.php?preview='+Date.now()+'#egitim';
}
function closePreview(){ modal.classList.remove('open'); formModal.classList.remove('preview-under'); if(!formModal.classList.contains('open')) document.body.classList.remove('modal-lock'); }

$('#newEdu').onclick=()=>openForm(false);
$('#closeDrawer').onclick=closeForm;
formModal.onclick=e=>{if(e.target===formModal)closeForm()};
document.querySelectorAll('.edit-btn').forEach(b=>b.onclick=()=>openForm(true,JSON.parse(b.dataset.egitim)));
document.querySelectorAll('.preview-btn').forEach(b=>b.onclick=()=>openPreview(false));
$('#formPreview').onclick=()=>openPreview(true);
$('#closePreview').onclick=$('#closePreview2').onclick=closePreview;
modal.onclick=e=>{if(e.target===modal)closePreview()};

document.querySelectorAll('.device-tabs button').forEach(b=>b.onclick=()=>{
  document.querySelectorAll('.device-tabs button').forEach(x=>x.classList.remove('active')); b.classList.add('active');
  $('#educationLiveFrame').style.width=b.dataset.width;
});

$('#eduSearch').oninput=function(){let q=this.value.toLocaleLowerCase('tr-TR');document.querySelectorAll('.edu-item').forEach(x=>x.style.display=x.dataset.name.includes(q)?'grid':'none')};
$('#eduSort').onchange=function(){let list=$('#eduList'),items=[...list.querySelectorAll('.edu-item')];items.sort((a,b)=>this.value==='old'?+a.dataset.id-+b.dataset.id:this.value==='az'?a.dataset.name.localeCompare(b.dataset.name,'tr'):+b.dataset.id-+a.dataset.id);items.forEach(x=>list.appendChild(x))};

const side=$('#ebbSideMenu'), overlay=$('#ebbMenuOverlay');
function openMenu(){side.classList.add('open');overlay.classList.add('open');side.setAttribute('aria-hidden','false');document.body.classList.add('modal-lock')}
function closeMenu(){side.classList.remove('open');overlay.classList.remove('open');side.setAttribute('aria-hidden','true');document.body.classList.remove('modal-lock')}
$('#ebbMenuOpen').onclick=openMenu; $('#ebbMenuClose').onclick=closeMenu; overlay.onclick=closeMenu;
document.addEventListener('keydown',e=>{if(e.key==='Escape'){closeMenu();closeForm();closePreview();}});
</script></body></html>