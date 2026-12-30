<?php
// Common presentation layer for the public PHP pages; no schema changes required.
require_once __DIR__ . '/../admin/site_ayar_helpers.php';
$settings = siteAyarlariOku();
$root = (basename(dirname($_SERVER['SCRIPT_NAME'] ?? '')) === 'admin') ? '../' : '';
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function webUrl($value): string { $url=trim((string)$value); return filter_var($url,FILTER_VALIDATE_URL) && in_array(strtolower((string)parse_url($url,PHP_URL_SCHEME)),['http','https'],true) ? $url : ''; }
function urlFor(string $path): string { global $root; return $root.$path; }
function imagePath($value): string {
    $path=trim(str_replace('\\','/',(string)$value)); if($path==='') return '';
    $path=preg_replace('~^(?:\./|\.\./|admin/|images/)+~','',$path);
    $parts=explode('/',$path);
    if(in_array('..',$parts,true)||in_array('.',$parts,true))return '';
    if(!is_file(__DIR__.'/../admin/images/'.$path))return '';
    return urlFor('admin/images/'.implode('/',array_map('rawurlencode',$parts)));
}
function rows(PDO $db,string $sql,array $params=[]): array {
    try{$st=$db->prepare($sql);$st->execute($params);return $st->fetchAll(PDO::FETCH_ASSOC);}catch(Throwable $error){error_log('Public query failed: '.$error->getMessage());return [];}
}
function excerpt($value,int $length=160): string {
    $text=trim(preg_replace('/\s+/u',' ',html_entity_decode(strip_tags((string)$value),ENT_QUOTES,'UTF-8'))??'');
    if(function_exists('mb_strimwidth'))return mb_strimwidth($text,0,$length,'…','UTF-8');
    return strlen($text)>$length?substr($text,0,$length).'…':$text;
}
function dateLabel(array $row): string {
    foreach(['yayin_tarihi','created_at','eklenme_tarihi','tarih','updated_at','guncelleme_tarihi'] as $key){if(!empty($row[$key])&&($time=strtotime((string)$row[$key])))return date('d.m.Y',$time);}return '';
}
function projectCategory(array $p): string { return in_array(($p['portfoy_kategorisi']??''),['Yazılım','UI/UX','Sanat','Diğer'],true)?$p['portfoy_kategorisi']:''; }
// The fallback stays visible when the CDN/font cannot be loaded.
function uiIcon(string $class,string $fallback,string $extra=''): string {
 return '<span class="ui-icon '.h($extra).'" aria-hidden="true"><i class="fa-solid '.h($class).'"></i><span class="icon-fallback">'.h($fallback).'</span></span>';
}
function navIcon(string $id): string {
 $icons=['home'=>['fa-house','⌂'],'portfolio'=>['fa-briefcase','▣'],'blog'=>['fa-newspaper','▤'],'about'=>['fa-user','●'],'contact'=>['fa-envelope','✉']];
 return isset($icons[$id])?uiIcon($icons[$id][0],$icons[$id][1],'nav-icon'):'';
}
function bentoSize(int $index,int $count): string {
 $remaining=$count-($index-$index%5);$position=$index%5;
 if($remaining===1)return 'full';if($remaining===2)return 'half';
 if($remaining===4&&$position===3)return 'full';
 return ['hero','small','small','square','wide'][$position];
}
function startPage(string $title,string $description,string $page,string $canonical=''): void {
  global $settings;
  $ambientPhoto=imagePath($settings['arka_plan_resmi']??'');
  header('X-Frame-Options: SAMEORIGIN');header('X-Content-Type-Options: nosniff');header('Referrer-Policy: strict-origin-when-cross-origin');header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
  $full=$title==='Elif Betül Bayram'?$title.' — Kişisel portföy ve blog':$title.' | Elif Betül Bayram';
  $nav=['home'=>['index.php','Ana Sayfa'],'portfolio'=>['projeler.php','Portföy'],'blog'=>['admin/elifinblogu.php','Blog'],'about'=>['admin/index_hakkimda.php','Hakkımda'],'contact'=>['index.php#iletisim','İletişim']];
  ?>
<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=h($full)?></title><meta name="description" content="<?=h($description)?>"><meta property="og:title" content="<?=h($full)?>"><meta property="og:description" content="<?=h($description)?>"><meta property="og:site_name" content="Elif Betül Bayram"><meta name="author" content="Elif Betül Bayram">
<?php if($canonical!==''||$page==='home'):?><link rel="canonical" href="<?=h('https://elifbetulbayram.com/'.$canonical)?>"><?php endif;?>
<script>document.documentElement.dataset.theme='dark';try{document.documentElement.dataset.theme=localStorage.getItem('elif-theme')||'dark';document.documentElement.dataset.motion=localStorage.getItem('elif-motion')||'running'}catch{}</script>
<link rel="stylesheet" id="font-awesome-css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer"><link rel="stylesheet" href="<?=h(urlFor('assets/public.css?v=20261228'))?>"><link rel="stylesheet" href="<?=h(urlFor('assets/liquid.css?v=20261228-7'))?>"><script defer src="<?=h(urlFor('assets/portrait.js?v=20261228-7'))?>"></script><script defer src="<?=h(urlFor('assets/public.js?v=20261228-7'))?>"></script></head><body><div class="ambient-backdrop" aria-hidden="true"><?php if($ambientPhoto):?><img class="ambient-photo" src="<?=h($ambientPhoto)?>" alt="" decoding="async"><?php endif;?><div class="ambient-ribbon"></div></div><a class="skip" href="#main">İçeriğe geç</a><header class="site-head shell"><a class="wordmark" href="<?=h(urlFor('index.php'))?>">elifbetulbayram<span>.com</span></a><nav id="site-menu" aria-label="Ana menü"><?php foreach($nav as $id=>$entry):?><a href="<?=h(urlFor($entry[0]))?>" <?=$page===$id?'aria-current="page"':''?>><?=navIcon($id)?><span><?=h($entry[1])?></span></a><?php endforeach;?></nav><div class="head-actions"><button type="button" class="icon-btn" data-theme-toggle aria-label="Temayı değiştir"><?=uiIcon('fa-sun','☀')?></button></div></header>
<?php }
function socials(): void {global $settings; $names=['github'=>'GitHub','instagram'=>'Instagram','upwork'=>'Upwork','armut'=>'Armut'];?><div class="socials"><?php foreach($names as $key=>$label):$link=webUrl($settings['sosyal_'.$key]??'');if($link && !empty($settings['sosyal_'.$key.'_goster'])):?><a href="<?=h($link)?>" target="_blank" rel="noopener noreferrer"><?=h($label)?> <?=uiIcon('fa-arrow-up-right-from-square','↗')?></a><?php endif;endforeach;?></div><?php }
function contactBlock(): void { global $settings; ?>
<section class="section" id="iletisim"><div class="contact"><div><h2>İletişim</h2></div><div class="contacts">
<?php $email=trim((string)($settings['iletisim_email']??''));$phone=trim((string)($settings['iletisim_telefon']??''));$location=trim((string)($settings['iletisim_lokasyon']??''));
if(!empty($settings['iletisim_email_goster'])&&filter_var($email,FILTER_VALIDATE_EMAIL)):?><a class="contact-row" href="mailto:<?=h($email)?>"><small>E-posta</small><span><?=h($email)?> ↗</span></a><?php endif;
if(!empty($settings['iletisim_telefon_goster'])&&$phone!==''):?><a class="contact-row" href="tel:<?=h(preg_replace('/[^0-9+]/','',$phone))?>"><small>Telefon</small><span><?=h($phone)?> ↗</span></a><?php endif;
if(!empty($settings['iletisim_lokasyon_goster'])&&$location!==''):?><div class="contact-row"><small>Konum</small><span><?=h($location)?></span></div><?php endif; socials();?></div></div></section><?php }
function endPage(): void {?><footer class="site-foot shell"><span>© <?=date('Y')?> Elif Betül Bayram</span><div class="footer-actions"><button type="button" class="motion-toggle" data-motion-toggle aria-pressed="false" hidden>Arka planı durdur</button><a href="<?=h(urlFor('admin/login.php'))?>">Yönetici girişi</a></div></footer></body></html><?php }
function cover(string $img,string $title,string $href): void {?><a class="cover" href="<?=h($href)?>" aria-label="<?=h($title)?>"><?php if($img):?><img src="<?=h($img)?>" alt="<?=h($title)?>" loading="lazy"><?php else:?><span class="placeholder"><?=h($title)?></span><?php endif;?></a><?php }
function projectCard(array $p): void {
  $title=(string)($p['proje_adi']??'Proje');$category=projectCategory($p);$href=urlFor('admin/proje_detay.php?id='.(int)$p['id']);$img=imagePath($p['kapak_gorseli']??$p['gorsel']??$p['resim']??'');
  ?><article class="project-card" data-item data-category="<?=h($category)?>"><?php cover($img,$title,$href);?><?php if($category):?><div class="card-meta"><?=h($category)?></div><?php endif;?><h3 class="card-title"><a href="<?=h($href)?>"><?=h($title)?> ↗</a></h3><?php if(!empty($p['kisa_aciklama'])):?><p class="card-desc"><?=h(excerpt($p['kisa_aciklama']))?></p><?php endif;?></article><?php
}
function postCard(array $p): void {
 $title=(string)($p['baslik']??'Yazı');$cat=(string)($p['kategori']??'');$href=urlFor('admin/blog_detay.php?id='.(int)$p['id']);$img=imagePath($p['kapak_gorseli']??$p['gorsel']??'');
 ?><article class="post-card" data-item data-category="<?=h($cat)?>"><?php cover($img,$title,$href);?><div class="card-meta"><?php if($cat):?><span class="chip"><?=h($cat)?></span><?php endif;?><?php if(dateLabel($p)):?><span><?=h(dateLabel($p))?></span><?php endif;?></div><h3 class="card-title"><a href="<?=h($href)?>"><?=h($title)?></a></h3><p class="card-desc"><?=h(excerpt($p['kisa_aciklama']??$p['icerik']??'',125))?></p></article><?php
}
function bentoProject(array $p,int $i,int $count): void {
 $title=(string)($p['proje_adi']??'Proje');$cat=projectCategory($p);$href=urlFor('admin/proje_detay.php?id='.(int)$p['id']);$img=imagePath($p['kapak_gorseli']??$p['gorsel']??$p['resim']??'');
 ?><article class="bento-card" data-item data-category="<?=h($cat)?>" data-bento-size="<?=h(bentoSize($i,$count))?>" data-search-text="<?=h($title.' '.($p['kisa_aciklama']??''))?>"><a href="<?=h($href)?>"><?php if($img):?><img src="<?=h($img)?>" alt="" loading="lazy"><?php else:?><span class="placeholder" aria-hidden="true"></span><?php endif;?><div class="bento-caption"><div><h3><?=h($title)?></h3><?php if($cat):?><p><?=h($cat)?></p><?php endif;?></div><span class="bento-arrow" aria-hidden="true"><?=uiIcon('fa-arrow-right','→')?></span></div></a></article><?php
}
function homePost(array $p): void {
 $title=(string)($p['baslik']??'Yazı');$href=urlFor('admin/blog_detay.php?id='.(int)$p['id']);$img=imagePath($p['kapak_gorseli']??$p['gorsel']??'');
 ?><article class="home-post"><?php cover($img,$title,$href);?><h3><a href="<?=h($href)?>"><?=h($title)?></a></h3></article><?php
}
function magazinePost(array $p,int $i,int $count): void {
 $title=(string)($p['baslik']??'Yazı');$cat=(string)($p['kategori']??'');$href=urlFor('admin/blog_detay.php?id='.(int)$p['id']);$img=imagePath($p['kapak_gorseli']??$p['gorsel']??'');
 ?><article class="bento-card" data-item data-category="<?=h($cat)?>" data-bento-size="<?=h(bentoSize($i,$count))?>" data-search-text="<?=h($title.' '.($p['kisa_aciklama']??''))?>"><a href="<?=h($href)?>"><?php if($img):?><img src="<?=h($img)?>" alt="" loading="lazy"><?php else:?><span class="placeholder" aria-hidden="true"></span><?php endif;?><div class="bento-caption"><div><span class="meta"><?php if($cat):?><?=h($cat)?><?php endif;?><?php if(dateLabel($p)):?><?php if($cat):?> · <?php endif;?><?=h(dateLabel($p))?><?php endif;?></span><h3><?=h($title)?></h3><?php if($i%5===0&&!empty($p['kisa_aciklama'])):?><p><?=h(excerpt($p['kisa_aciklama'],130))?></p><?php endif;?></div><span class="bento-arrow" aria-hidden="true"><?=uiIcon('fa-arrow-right','→')?></span></div></a></article><?php
}
function gallery(array $images,string $title): void {
 $images=array_values(array_unique(array_filter($images)));if(!$images)return;
 ?><div data-gallery><button type="button" class="gallery-main" data-open-gallery><img data-main-img src="<?=h($images[0])?>" alt="<?=h($title)?>"><span class="gallery-hint">Galeriyi aç (<?=count($images)?>)</span></button><div class="thumbs"><?php foreach($images as $i=>$src):?><button type="button" data-gallery-src="<?=h($src)?>" aria-pressed="<?=$i===0?'true':'false'?>" aria-label="Görsel <?=$i+1?>"><img src="<?=h($src)?>" alt="<?=h($title)?> — görsel <?=$i+1?>" loading="lazy"></button><?php endforeach;?></div><dialog class="gallery-dialog"><div class="dialog-top"><span><?=h($title)?></span><button type="button" class="icon-btn" data-close-gallery aria-label="Galeriyi kapat"><?=uiIcon('fa-xmark','×')?></button></div><img class="dialog-image" src="<?=h($images[0])?>" alt="<?=h($title)?>"><div class="dialog-controls"><button type="button" class="icon-btn" data-prev aria-label="Önceki görsel"><?=uiIcon('fa-chevron-left','‹')?></button><span data-gallery-status></span><button type="button" class="icon-btn" data-next aria-label="Sonraki görsel"><?=uiIcon('fa-chevron-right','›')?></button></div></dialog></div><?php
}
function publishedGallery(PDO $db,array $p,string $kind): array {
 require_once __DIR__.'/../admin/gallery_helper.php';$images=[imagePath($p['kapak_gorseli']??$p['gorsel']??'')];foreach(ebbGalleryRows($db,$kind,(int)$p['id']) as $g){$images[]=imagePath($g['dosya_adi']??'');}return $images;
}
