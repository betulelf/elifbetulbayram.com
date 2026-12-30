<?php
require_once __DIR__.'/admin/db.php';
require_once __DIR__.'/assets/public.php';
$projects=rows($db,"SELECT * FROM projeler WHERE durum='yayinda' ORDER BY id DESC LIMIT 3");
$posts=rows($db,"SELECT * FROM blog_yazilari WHERE durum='yayinda' ORDER BY id DESC LIMIT 3");
$portraitPreview=!empty($portraitPreview);
$portraitAsset=imagePath($settings['profil_resmi']??'');
$portrait=!empty($settings['profil_goster'])?$portraitAsset:'';
$name=trim((string)($settings['hero_isim']??'Elif Betül').' '.(string)($settings['hero_vurgu']??'Bayram'));
if($name==='')$name='Elif Betül Bayram';
startPage('Elif Betül Bayram','Elif Betül Bayram’ın kişisel portföyü ve blogu.','home');
?>
<main class="shell" id="main">
<section class="hero-landing portrait-enter <?=$portrait?'':'hero-no-photo'?>" data-portrait-panel="home" <?=$portraitPreview?'data-admin-portrait-preview':''?> aria-labelledby="hero-title">
 <div class="hero-landing-copy"><h1 data-portrait-shift id="hero-title"><?=h($name)?></h1>
  <div class="hero-landing-actions" data-portrait-shift><a class="hero-glass-button primary" href="<?=h(urlFor('projeler.php'))?>">Portföyümü incele <?=uiIcon('fa-arrow-right','→')?></a><a class="hero-glass-button" href="<?=h(urlFor('admin/elifinblogu.php'))?>">Blogumu oku <?=uiIcon('fa-arrow-right','→')?></a></div>
 </div>
 <?php if($portrait||$portraitPreview):?><div class="hero-landing-art" data-portrait-media <?=$portrait?'':'hidden'?>><div class="hero-photo"><img <?php if($portraitAsset):?>src="<?=h($portraitAsset)?>"<?php endif;?> alt="<?=h($name)?>" fetchpriority="high"></div></div><?php endif;?>
</section>
<hr class="rule">
<section class="section" id="portfoy"><div class="section-heading"><h2>Portföy</h2><a class="text-link" href="<?=h(urlFor('projeler.php'))?>">Tümünü gör <?=uiIcon('fa-arrow-right','→')?></a></div><div class="bento" data-count="<?=count($projects)?>"><?php foreach($projects as $i=>$p)bentoProject($p,$i,count($projects));if(!$projects):?><p class="empty">Henüz yayımlanmış proje bulunmuyor.</p><?php endif;?></div></section>
<hr class="rule">
<section class="section" id="blog"><div class="section-heading"><h2>Blog</h2><a class="text-link" href="<?=h(urlFor('admin/elifinblogu.php'))?>">Tümünü gör <?=uiIcon('fa-arrow-right','→')?></a></div><div class="home-journal"><?php foreach($posts as $p)homePost($p);if(!$posts):?><p class="empty">Henüz yayımlanmış yazı bulunmuyor.</p><?php endif;?></div></section>
<?php contactBlock();?>
</main><?php endPage();?>
