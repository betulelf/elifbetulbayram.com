<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/site_ayar_helpers.php';
$siteAyarlari = siteAyarlariOku();
$sorgu = $db->prepare("SELECT * FROM hakkimda_icerik WHERE id = 1 LIMIT 1");
$sorgu->execute();
$hakkimda = $sorgu->fetch(PDO::FETCH_ASSOC) ?: ['id'=>1,'baslik'=>'','icerik'=>'','durum'=>'arsiv'];
$durum = $hakkimda['durum'] ?: 'arsiv';
function eh($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EBB | Hakkımda Yönetimi</title>
<link rel="stylesheet" href="panel.css?v=42">
<link rel="stylesheet" href="admin_header.css?v=3">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
<style>
:root{--pink:#415873;--purple:#59718c;--navy:#1d2b3c;--ink:#172033;--muted:#73809a;--line:#e8edf5;--bg:#f7f9fd}
body{background:linear-gradient(135deg,#f9fbff,#f5f7ff 55%,#fbf7ff);color:var(--ink)}
.main-content{max-width:1660px;margin:26px auto 70px;padding:0 28px}
.module-head{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:22px}
.module-title{display:flex;align-items:center;gap:16px}.module-title .icon{width:58px;height:58px;border-radius:18px;display:grid;place-items:center;color:white;font-size:24px;background:linear-gradient(135deg,var(--pink),var(--purple));box-shadow:0 12px 28px rgba(155,92,255,.25)}
.module-title h1{margin:0;font-size:32px}.module-title p{margin:5px 0 0;color:var(--muted)}
.stat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px}.stat-card{background:#fff;border:1px solid var(--line);border-radius:22px;padding:22px;box-shadow:0 10px 30px rgba(22,34,58,.055);display:flex;align-items:center;gap:15px}.stat-card i{width:46px;height:46px;border-radius:15px;display:grid;place-items:center;background:#fff0f8;color:var(--pink);font-size:20px}.stat-card strong{font-size:22px;display:block}.stat-card span{color:var(--muted);font-size:13px}
.editor-card{background:#fff;border:1px solid var(--line);border-radius:26px;box-shadow:0 14px 40px rgba(22,34,58,.06);overflow:hidden}.editor-head{padding:20px 24px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center}.editor-head h2{margin:0;font-size:20px}.editor-body{padding:26px}.grid-2{display:grid;grid-template-columns:1.05fr .95fr;gap:24px}.field{margin-bottom:20px}.field label{display:block;font-weight:800;margin-bottom:8px}.field small{display:block;color:var(--muted);margin-top:7px}.input,.about-textarea{width:100%;box-sizing:border-box;border:1px solid #dbe2ee;border-radius:14px;padding:13px 15px;background:#fff;font:inherit;outline:none}.input:focus,.about-textarea:focus{border-color:var(--pink);box-shadow:0 0 0 4px rgba(92,116,145,.09)}.about-textarea{min-height:260px;resize:vertical;line-height:1.7}.file-upload{display:flex;align-items:center;gap:12px;flex-wrap:wrap}.file-upload input[type=file]{position:absolute;opacity:0;pointer-events:none;width:1px;height:1px}.file-upload-label{display:inline-flex;align-items:center;gap:9px;padding:12px 16px;border-radius:13px;color:#fff;font-weight:800;cursor:pointer;background:linear-gradient(90deg,var(--pink),var(--purple));box-shadow:0 8px 18px rgba(92,116,145,.18);transition:.2s}.file-upload-label:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(155,92,255,.22)}.file-name{color:var(--muted);font-size:13px}
.profile-box{border:1px solid var(--line);border-radius:20px;padding:18px;background:#fbfcff}.profile-preview{height:220px;border-radius:16px;overflow:hidden;background:linear-gradient(135deg,#132238,#344255);display:grid;place-items:center;color:#cdd4e0;margin-top:12px}.profile-preview img{width:100%;height:100%;object-fit:cover}.toggle-row{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:15px 16px;border:1px solid var(--line);border-radius:16px;margin-top:12px;background:#fff}.toggle-copy strong{display:block;font-size:15px}.toggle-copy small{display:block;margin-top:4px;color:var(--muted);font-size:12px}.switch{position:relative;display:inline-flex;flex:0 0 auto;width:52px;height:29px}.switch input{position:absolute;opacity:0;width:0;height:0}.switch-slider{position:absolute;inset:0;border-radius:999px;background:#d9dfeb;cursor:pointer;transition:.22s;box-shadow:inset 0 0 0 1px rgba(23,32,51,.05)}.switch-slider:before{content:"";position:absolute;width:23px;height:23px;left:3px;top:3px;border-radius:50%;background:#fff;box-shadow:0 2px 7px rgba(25,35,55,.2);transition:.22s}.switch input:checked + .switch-slider{background:linear-gradient(90deg,var(--pink),var(--purple))}.switch input:checked + .switch-slider:before{transform:translateX(23px)}.switch input:focus-visible + .switch-slider{box-shadow:0 0 0 4px rgba(92,116,145,.12)}
.action-bar{display:flex;justify-content:flex-end;align-items:center;gap:10px;padding:18px 24px;border-top:1px solid var(--line);background:#fcfdff;position:sticky;bottom:0;z-index:4}.btn{border:0;border-radius:13px;padding:12px 18px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:9px}.btn-light{background:#eef2f8;color:#28364e}.btn-preview{background:#fff;border:1px solid #dbe2ee;color:#24324a}.btn-save{color:white;background:linear-gradient(90deg,var(--pink),var(--purple));box-shadow:0 8px 18px rgba(92,116,145,.22)}.preview-icon-btn{width:46px;height:46px;padding:0!important;justify-content:center!important;border-color:#415873!important;color:#415873!important;font-size:18px}.preview-icon-btn:hover{background:#eef3f8!important;box-shadow:0 0 0 4px rgba(92,116,145,.08)}
.status-wrap{position:relative}.status-menu{position:absolute;right:0;bottom:52px;width:230px;background:#fff;border:1px solid var(--line);border-radius:16px;padding:8px;box-shadow:0 18px 50px rgba(20,30,50,.18);display:none;z-index:20}.status-menu.open{display:block}.status-menu button{width:100%;border:0;background:transparent;text-align:left;padding:11px 12px;border-radius:10px;cursor:pointer;font-weight:700}.status-menu button:hover{background:#eef3f9;color:var(--pink)}
.notice{padding:13px 16px;border-radius:14px;margin-bottom:18px;font-weight:750}.notice.ok{background:#eafaf1;color:#17774c}.notice.err{background:#fff0f0;color:#a23a3a}
.modal{position:fixed;inset:0;background:rgba(12,19,33,.58);backdrop-filter:blur(8px);display:none;align-items:center;justify-content:center;padding:24px;z-index:2000}.modal.open{display:flex}.modal-box{width:min(1500px,96vw);height:min(900px,92vh);background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 30px 90px rgba(0,0,0,.28);display:flex;flex-direction:column}.modal-head{display:flex;align-items:center;justify-content:space-between;padding:15px 18px;border-bottom:1px solid var(--line)}.modal-head h3{margin:0}.modal-close{width:42px;height:42px;border:0;border-radius:13px;background:#f1f4f8;cursor:pointer;font-size:18px}.device-tabs{display:flex;gap:7px}.device-tabs button{border:0;border-radius:10px;padding:9px 13px;background:#f1f4f8;cursor:pointer}.device-tabs button.active{background:linear-gradient(90deg,var(--pink),var(--purple));color:#fff}.frame-stage{flex:1;background:#eef2f8;padding:18px;overflow:auto;display:flex;justify-content:center}.frame-shell{width:100%;height:100%;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 8px 30px rgba(22,34,58,.12);transition:.25s}.frame-shell.tablet{width:820px}.frame-shell.mobile{width:390px}.frame-shell iframe{width:100%;height:100%;border:0}
@media(max-width:950px){.grid-2{grid-template-columns:1fr}.stat-grid{grid-template-columns:repeat(2,1fr)}}@media(max-width:620px){.main-content{padding:0 14px}.stat-grid{grid-template-columns:1fr}.module-head{align-items:flex-start}.action-bar{flex-wrap:wrap}.btn{flex:1;justify-content:center}}
@media(max-width:650px){.modal-head{flex-wrap:wrap;gap:8px}.modal-head h3{font-size:14px}.device-tabs button{font-size:11px;padding:5px 7px}}
</style>
<link rel="stylesheet" href="admin-liquid.css?v=9">
</head>
<body class="liquid-admin">
<?php $admin_page_title='Hakkımda'; require __DIR__.'/admin_header.php'; ?>
<main class="main-content">
  <div class="module-head">
    <div class="module-title"><div class="icon"><i class="fa-solid fa-user-pen"></i></div><div><h1>Hakkımda</h1><p>Profilini ve Hakkımda içeriğini tek ekrandan yönet.</p></div></div>
  </div>

  <?php if(($_GET['durum']??'')==='basarili'):?><div class="notice ok">Değişiklikler başarıyla kaydedildi.</div><?php endif;?>
  <?php if(($_GET['durum']??'')==='hata'):?><div class="notice err"><?=eh($_GET['mesaj']??'Bir hata oluştu.')?></div><?php endif;?>

  <section class="stat-grid">
    <div class="stat-card"><i class="fa-solid fa-circle-check"></i><div><strong><?=ucfirst(str_replace('_',' ',$durum))?></strong><span>İçerik durumu</span></div></div>
    <div class="stat-card"><i class="fa-solid fa-image"></i><div><strong><?=!empty($siteAyarlari['profil_resmi'])?'Var':'Yok'?></strong><span>Profil fotoğrafı</span></div></div>
    <div class="stat-card"><i class="fa-solid fa-eye"></i><div><strong><?=!empty($siteAyarlari['hakkimda_profil_goster'])?'Açık':'Kapalı'?></strong><span>Hakkımda fotoğrafı</span></div></div>
  </section>

  <form class="editor-card" action="hakkimda_islem.php" method="post" enctype="multipart/form-data" id="aboutForm">
    <div class="editor-head"><h2><i class="fa-solid fa-pen-to-square"></i> Hakkımda Düzenleyici</h2><span style="color:#7d899e;font-size:13px">Değişiklikleri önce önizleyebilirsin.</span></div>
    <div class="editor-body">
      <input type="hidden" name="id" value="1">
      <input type="hidden" name="durum" id="durumInp" value="<?=eh($durum)?>">
      <div class="grid-2">
        <div>
          <div class="field"><label>Başlık</label><input class="input" type="text" name="baslik" id="baslikInp" value="<?=eh($hakkimda['baslik'])?>" required></div>
          <div class="field"><label for="aboutText">Hakkımda Metni</label>
            <textarea class="about-textarea" id="aboutText" name="icerik" placeholder="Kendini, yolculuğunu ve hedeflerini buraya yaz..."><?=eh(strip_tags($hakkimda['icerik']))?></textarea>
          </div>
        </div>
        <div>
          <div class="profile-box">
            <div class="field"><label>Profil Fotoğrafı</label><div class="file-upload"><input type="file" name="profil_resmi" id="profilResmi" accept="image/jpeg,image/png,image/webp"><label class="file-upload-label" for="profilResmi"><i class="fa-solid fa-image"></i> Fotoğraf Seç</label><span class="file-name" id="fileName">Seçilen dosya yok</span></div><small>JPG, PNG veya WEBP · en fazla 5 MB</small></div>
            <div class="profile-preview" id="profilePreview"><?php if(!empty($siteAyarlari['profil_resmi'])):?><img src="<?=eh($siteAyarlari['profil_resmi'])?>?v=<?=time()?>" alt="Profil fotoğrafı"><?php else:?><span>Profil fotoğrafı bulunmuyor</span><?php endif;?></div>
            <div class="toggle-row"><div class="toggle-copy"><strong>Hakkımda sayfasında göster</strong><small>(Kapalıysa Hakkımda sayfasında profil fotoğrafı gösterilmez.)</small></div><label class="switch"><input type="checkbox" id="hakkimda_profil_goster" name="hakkimda_profil_goster" <?=!empty($siteAyarlari['hakkimda_profil_goster'])?'checked':''?>><span class="switch-slider"></span></label></div>
            <div class="toggle-row"><div class="toggle-copy"><strong>Blog sağ bölümünde göster</strong><small>(Açıksa profil fotoğrafı blogdaki profil kartında gösterilir.)</small></div><label class="switch"><input type="checkbox" name="blog_sidebar_profil_goster" <?=!empty($siteAyarlari['blog_sidebar_profil_goster'])?'checked':''?>><span class="switch-slider"></span></label></div>
          </div>
        </div>
      </div>
    </div>
    <div class="action-bar">
      <div class="status-wrap">
        <button type="button" class="btn btn-light" id="statusBtn"><i class="fa-solid fa-box-archive"></i> <span id="statusText"><?=eh(ucfirst(str_replace('_',' ',$durum)))?></span> <i class="fa-solid fa-chevron-up"></i></button>
        <div class="status-menu" id="statusMenu">
          <button type="button" data-status="arsiv"><i class="fa-solid fa-box-archive"></i> Arşivde</button>
          <button type="button" data-status="taslak"><i class="fa-solid fa-floppy-disk"></i> Taslak</button>
          <button type="button" data-status="yapim_asamasinda"><i class="fa-solid fa-clock"></i> Yapım Aşamasında</button>
          <button type="button" data-status="yayinda"><i class="fa-solid fa-globe"></i> Yayında</button>
        </div>
      </div>
      <button type="button" class="btn btn-preview preview-icon-btn" id="previewBtn" title="Canlı Önizleme" aria-label="Canlı Önizleme"><i class="fa-regular fa-eye"></i></button>
      <button type="submit" class="btn btn-save"><i class="fa-solid fa-floppy-disk"></i> Değişiklikleri Kaydet</button>
    </div>
  </form>
</main>

<div class="modal" id="previewModal">
  <div class="modal-box">
    <div class="modal-head"><div><h3><i class="fa-regular fa-eye"></i> Canlı Önizleme</h3></div><div style="display:flex;align-items:center;gap:12px"><label style="display:flex;align-items:center;gap:6px;font-size:12px;white-space:nowrap"><input type="checkbox" id="previewPhotoToggle"> Fotoğraf</label><div class="device-tabs"><button type="button" class="active" data-device="desktop">Masaüstü</button><button type="button" data-device="tablet">Tablet</button><button type="button" data-device="mobile">Mobil</button></div><button class="modal-close" type="button" id="modalClose"><i class="fa-solid fa-xmark"></i></button></div></div>
    <div class="frame-stage"><div class="frame-shell" id="frameShell"><iframe id="previewFrame" src="hakkimda_canli_onizleme.php"></iframe></div></div>
  </div>
</div>
<script>
const form=document.getElementById('aboutForm'), editor=document.getElementById('aboutText');
const statusBtn=document.getElementById('statusBtn'),statusMenu=document.getElementById('statusMenu'),statusInp=document.getElementById('durumInp'),statusText=document.getElementById('statusText');
statusBtn.addEventListener('click',()=>statusMenu.classList.toggle('open'));
document.querySelectorAll('[data-status]').forEach(b=>b.addEventListener('click',()=>{statusInp.value=b.dataset.status;statusText.textContent=b.textContent.trim();statusMenu.classList.remove('open')}));
document.addEventListener('click',e=>{if(!e.target.closest('.status-wrap'))statusMenu.classList.remove('open')});
const photo=document.getElementById('profilResmi'),pp=document.getElementById('profilePreview'),fileName=document.getElementById('fileName');let previewPhoto='';
photo.addEventListener('change',()=>{const f=photo.files[0];fileName.textContent=f?f.name:'Seçilen dosya yok';if(!f)return;const r=new FileReader();r.onload=e=>{previewPhoto=e.target.result;pp.innerHTML='<img src="'+previewPhoto+'" alt="Önizleme">';sendPreview()};r.readAsDataURL(f)});
const modal=document.getElementById('previewModal'),frame=document.getElementById('previewFrame'),shell=document.getElementById('frameShell');
function previewPayload(){return {type:'about-preview',baslik:document.getElementById('baslikInp').value,icerik:editor.value,profilGoster:document.getElementById('hakkimda_profil_goster').checked,profilResmi:previewPhoto};}
const previewToggle=document.getElementById('previewPhotoToggle'),profileSetting=document.getElementById('hakkimda_profil_goster');
function sendPreview(){if(!modal.classList.contains('open'))return;previewToggle.checked=profileSetting.checked;try{frame.contentWindow.postMessage(previewPayload(),location.origin)}catch(e){}}
previewToggle.addEventListener('change',()=>{profileSetting.checked=previewToggle.checked;sendPreview()});
document.getElementById('previewBtn').addEventListener('click',()=>{modal.classList.add('open');document.body.style.overflow='hidden';setTimeout(sendPreview,250)});
document.getElementById('modalClose').addEventListener('click',()=>{modal.classList.remove('open');document.body.style.overflow=''});modal.addEventListener('click',e=>{if(e.target===modal){modal.classList.remove('open');document.body.style.overflow=''}});
frame.addEventListener('load',sendPreview);['input','keyup','change'].forEach(evt=>form.addEventListener(evt,()=>{if(modal.classList.contains('open'))sendPreview()}));
document.querySelectorAll('[data-device]').forEach(b=>b.addEventListener('click',()=>{document.querySelectorAll('[data-device]').forEach(x=>x.classList.remove('active'));b.classList.add('active');shell.className='frame-shell'+(b.dataset.device==='desktop'?'':' '+b.dataset.device)}));
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&modal.classList.contains('open')){modal.classList.remove('open');document.body.style.overflow=''}});
</script>
</body>
</html>
