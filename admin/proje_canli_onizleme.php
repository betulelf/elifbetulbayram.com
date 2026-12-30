<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/gallery_helper.php';
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function img_path($v){
    $v=trim((string)$v);
    if($v==='') return '';
    $v=str_replace('\\','/',$v);
    return 'images/'.basename($v);
}
$id=(int)($_GET['id']??0);
$project=null;
$gallery=[];
if($id>0){
    try{
        $st=$db->prepare('SELECT * FROM projeler WHERE id=? LIMIT 1');
        $st->execute([$id]);
        $project=$st->fetch(PDO::FETCH_ASSOC)?:null;
        if($project){
            ebbEnsureGalleryTables($db);
            $gallery=ebbGalleryRows($db,'project',$id);
        }
    }catch(Throwable $e){}
}
$title=$project['proje_adi']??'Proje Başlığı';
$summary=$project['kisa_aciklama']??'Kısa açıklama burada görünecek.';
$content=$project['icerik']??'';
$live=$project['canli_link']??'';
$github=$project['github_link']??'';
$images=[];
if($project && !empty($project['kapak_gorseli'])) $images[]=img_path($project['kapak_gorseli']);
foreach($gallery as $g){ if(!empty($g['dosya_adi'])) $images[]=img_path($g['dosya_adi']); }
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Canlı Proje Önizleme</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
<link rel="stylesheet" href="../style.css?v=1.0.16">
<style>
html,body{margin:0;min-height:100%;background:#07111f;color:#f8fafc;font-family:Arial,sans-serif}body{overflow-x:hidden}.preview-badge{position:fixed;left:14px;bottom:14px;z-index:20;background:#ffffffed;color:#172033;border:1px solid #e6eaf0;border-radius:999px;padding:8px 12px;font-size:11px;font-weight:800;box-shadow:0 8px 28px #0003}.preview-badge i{color:#ec4899;margin-right:6px}.p-wrap{max-width:1180px;margin:auto;padding:32px 24px 70px}.p-head{display:flex;align-items:center;justify-content:space-between;gap:20px;margin-bottom:34px}.p-title h1{font-size:48px;margin:0 0 8px}.p-title p{color:#aeb9ca;margin:0}.p-back{border:1px solid #ffffff22;border-radius:12px;padding:12px 16px;color:#fff;text-decoration:none}.p-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.p-card{border:1px solid #ffffff18;border-radius:18px;overflow:hidden;background:#0d1929;box-shadow:0 15px 35px #0002}.p-card-media{height:220px;background:#111827;position:relative;overflow:hidden}.p-card-media img{width:100%;height:100%;object-fit:cover;display:block}.p-empty-media{height:100%;display:grid;place-items:center;color:#64748b;font-size:38px}.p-body{padding:20px}.p-body h2{margin:0 0 8px;font-size:22px}.p-body p{color:#b8c1d3;line-height:1.55;min-height:50px}.p-links{display:flex;gap:9px;flex-wrap:wrap}.p-links a{color:#fff;text-decoration:none;border:1px solid #ffffff20;border-radius:10px;padding:10px 12px}.p-links a:first-child{background:#e83f98;border-color:#e83f98}.preview-detail{margin-top:24px;border:1px solid #ffffff14;background:#0b1726;border-radius:18px;padding:20px;color:#c2cbda;line-height:1.7}.preview-gallery{display:none;position:fixed;inset:0;background:#050b14e8;backdrop-filter:blur(10px);z-index:50;align-items:center;justify-content:center;padding:24px}.preview-gallery.is-open{display:flex}.gallery-box{width:min(1000px,94vw);position:relative}.gallery-main{height:min(68vh,620px);border-radius:18px;overflow:hidden;background:#020617}.gallery-main img{width:100%;height:100%;object-fit:contain}.gallery-close{position:absolute;right:10px;top:10px;z-index:3;width:42px;height:42px;border:0;border-radius:50%;background:#fff;color:#111827;cursor:pointer}.gallery-nav{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border:0;border-radius:50%;background:#fff;color:#111827;cursor:pointer}.gallery-prev{left:12px}.gallery-next{right:12px}.gallery-thumbs{display:flex;gap:8px;margin-top:10px;overflow-x:auto}.gallery-thumbs img{width:88px;height:58px;object-fit:cover;border-radius:8px;border:2px solid transparent;cursor:pointer}.gallery-thumbs img.active{border-color:#ec4899}.media-open{position:absolute;right:12px;bottom:12px;border:0;border-radius:10px;background:#fff;color:#172033;padding:8px 11px;font-weight:800;cursor:pointer;box-shadow:0 7px 20px #0004}.ebb-menu,.ebb-menu-overlay{display:none!important}@media(max-width:850px){.p-grid{grid-template-columns:1fr 1fr}}@media(max-width:560px){.p-grid{grid-template-columns:1fr}.p-title h1{font-size:38px}.p-head{align-items:flex-start;flex-direction:column}.brand-copy{display:none}}
</style>
</head>
<body class="home-refresh public-inner">
<header class="navbar ebb-navbar">
  <div class="container ebb-nav-inner">
    <a href="#" class="brand ebb-brand" onclick="return false">
      <span class="brand-logo">EBB</span>
      <span class="brand-copy"><strong>Elif Betül Bayram</strong><small>Full Stack Developer</small></span>
    </a>
    <div class="ebb-nav-actions">
      <a class="ebb-nav-work" href="#" onclick="return false">Benimle Çalışın <i class="fa-solid fa-arrow-right"></i></a>
      <button class="hamburger ebb-hamburger" type="button" aria-label="Menü" disabled><i class="fa-solid fa-bars"></i></button>
    </div>
  </div>
</header>
<main class="p-wrap">
  <div class="p-head"><div class="p-title"><h1>Projelerim</h1><p>Yayındaki web, uygulama ve geliştirme çalışmalarım.</p></div><a class="p-back" href="#" onclick="return false"><i class="fa-solid fa-arrow-left"></i> Ana Sayfaya Dön</a></div>
  <section class="p-grid"><article class="p-card" id="liveCard"><div class="p-card-media" id="cardMedia"><div class="p-empty-media" id="emptyMedia"><i class="fa-regular fa-image"></i></div><button class="media-open" id="openGallery" type="button" style="display:none"><i class="fa-regular fa-images"></i> Galeriyi Gör</button></div><div class="p-body"><h2 id="cardTitle"><?= h($title) ?></h2><p id="cardSummary"><?= h($summary) ?></p><div class="p-links"><a href="#" onclick="return false">Detay</a><a id="cardLive" href="<?=h($live)?>" target="_blank" rel="noopener" style="<?= $live?'':'display:none' ?>">Canlı Site</a><a id="cardGithub" href="<?=h($github)?>" target="_blank" rel="noopener" style="<?= $github?'':'display:none' ?>">GitHub</a></div></div></article></section>
  <section class="preview-detail" id="detailContent"><?= $content ?: '<p>Proje detayları burada görünecek.</p>' ?></section>
</main>
<div class="preview-badge"><i class="fa-solid fa-bolt"></i> Canlı Önizleme — değişiklikler kaydetmeden yansır</div>
<div class="preview-gallery" id="gallery"><div class="gallery-box"><button class="gallery-close" id="galleryClose"><i class="fa-solid fa-xmark"></i></button><div class="gallery-main"><img id="galleryImage" alt="Proje görseli"><button class="gallery-nav gallery-prev" id="galleryPrev"><i class="fa-solid fa-chevron-left"></i></button><button class="gallery-nav gallery-next" id="galleryNext"><i class="fa-solid fa-chevron-right"></i></button></div><div class="gallery-thumbs" id="galleryThumbs"></div></div></div>
<script>
const initialImages=<?= json_encode($images, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>;
let state={title:<?=json_encode($title,JSON_UNESCAPED_UNICODE)?>,summary:<?=json_encode($summary,JSON_UNESCAPED_UNICODE)?>,content:<?=json_encode($content,JSON_UNESCAPED_UNICODE)?>,live:<?=json_encode($live,JSON_UNESCAPED_UNICODE)?>,github:<?=json_encode($github,JSON_UNESCAPED_UNICODE)?>,images:initialImages};
let galleryIndex=0;
const $=s=>document.querySelector(s);
function render(){
  $('#cardTitle').textContent=state.title||'Proje Başlığı';
  $('#cardSummary').textContent=state.summary||'Kısa açıklama burada görünecek.';
  $('#detailContent').innerHTML=state.content||'<p>Proje detayları burada görünecek.</p>';
  const live=$('#cardLive'),git=$('#cardGithub'); live.style.display=state.live?'inline-block':'none'; git.style.display=state.github?'inline-block':'none'; if(state.live)live.href=state.live;if(state.github)git.href=state.github;
  const media=$('#cardMedia'); media.querySelectorAll('img.card-cover').forEach(x=>x.remove());
  const imgs=(state.images||[]).filter(Boolean); $('#emptyMedia').style.display=imgs.length?'none':'grid'; $('#openGallery').style.display=imgs.length>1?'block':'none';
  if(imgs.length){const img=document.createElement('img');img.className='card-cover';img.src=imgs[0];img.alt=state.title||'Proje';media.insertBefore(img,media.firstChild);}
  renderGallery();
}
function renderGallery(){const imgs=(state.images||[]).filter(Boolean), thumbs=$('#galleryThumbs');thumbs.innerHTML='';if(!imgs.length)return;galleryIndex=Math.max(0,Math.min(galleryIndex,imgs.length-1));$('#galleryImage').src=imgs[galleryIndex];imgs.forEach((src,i)=>{const t=document.createElement('img');t.src=src;t.className=i===galleryIndex?'active':'';t.onclick=()=>{galleryIndex=i;renderGallery()};thumbs.appendChild(t)});$('#galleryPrev').style.display=imgs.length>1?'block':'none';$('#galleryNext').style.display=imgs.length>1?'block':'none';}
function openGallery(){if(!(state.images||[]).length)return;$('#gallery').classList.add('is-open');}
function closeGallery(){$('#gallery').classList.remove('is-open');}
$('#openGallery').onclick=openGallery;$('#cardMedia').addEventListener('dblclick',openGallery);$('#galleryClose').onclick=closeGallery;$('#gallery').addEventListener('click',e=>{if(e.target===$('#gallery'))closeGallery()});$('#galleryPrev').onclick=()=>{const n=state.images.length;galleryIndex=(galleryIndex-1+n)%n;renderGallery()};$('#galleryNext').onclick=()=>{const n=state.images.length;galleryIndex=(galleryIndex+1)%n;renderGallery()};
window.addEventListener('message',e=>{if(!e.data||e.data.type!=='EBB_PROJECT_PREVIEW')return;state={...state,...e.data.payload};galleryIndex=0;render();});
window.parent?.postMessage({type:'EBB_PROJECT_PREVIEW_READY'},'*');render();
</script>
</body></html>
