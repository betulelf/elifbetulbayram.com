<?php
require_once __DIR__.'/db.php';require_once __DIR__.'/../assets/public.php';
$portraitPreview=!empty($portraitPreview);
$about=rows($db,$portraitPreview?"SELECT * FROM hakkimda_icerik WHERE id=1 LIMIT 1":"SELECT * FROM hakkimda_icerik WHERE id=1 AND durum='yayinda' LIMIT 1")[0]??null;
$portraitAsset=imagePath($settings['profil_resmi']??'');
$portrait=!empty($settings['hakkimda_profil_goster'])?$portraitAsset:'';
$education=rows($db,'SELECT * FROM egitim_bilgileri ORDER BY id DESC');
$languages=rows($db,'SELECT * FROM programlama_diller ORDER BY id DESC');
$ides=rows($db,'SELECT * FROM kullanilan_ideler ORDER BY id DESC');
$certs=rows($db,'SELECT * FROM sertifika_bilgileri ORDER BY id DESC');
$foreign=rows($db,'SELECT * FROM yabanci_diller ORDER BY id DESC');
$name=trim((string)($settings['hero_isim']??'Elif Betül').' '.(string)($settings['hero_vurgu']??'Bayram'));if($name==='')$name='Elif Betül Bayram';
startPage('Hakkımda','Elif Betül Bayram’ın eğitimi, ilgi alanları ve çalışmaları.','about','admin/index_hakkimda.php');
?><main class="shell" id="main">
 <div class="page-intro"><h1>Hakkımda</h1></div><hr class="rule">
 <section class="resume-bio portrait-enter <?=$portrait?'':'no-portrait'?>" data-portrait-panel="about" <?=$portraitPreview?'data-admin-portrait-preview':''?> aria-labelledby="resume-name"><?php if($portrait||$portraitPreview):?><div class="resume-portrait" data-portrait-media <?=$portrait?'':'hidden'?>><img <?php if($portraitAsset):?>src="<?=h($portraitAsset)?>"<?php endif;?> alt="<?=h($name)?>"></div><?php endif;?>
 <div class="resume-bio-copy"><h2 id="resume-name" data-portrait-shift><?=h($name)?></h2><?php if($about):?><div class="rich" data-portrait-shift data-preview-bio><?=$about['icerik']??''?></div><?php else:?><div class="rich" data-portrait-shift data-preview-bio><p>Bilgisayar Programcılığı ve Sosyoloji.</p></div><?php endif;?></div></section>
 <hr class="rule">
 <?php if($education||$foreign||$certs||$languages||$ides):?><div class="resume-grid">
 <div class="resume-col">
  <?php if($education):?><section class="resume-section"><h2>Eğitim</h2><ul class="resume-timeline"><?php foreach($education as $r):?><li><strong><?=h($r['bolum']??$r['derece']??'')?></strong><?php if(!empty($r['kurum'])):?><span><?=h($r['kurum'])?></span><?php endif;?><?php if(!empty($r['derece'])&&!empty($r['bolum'])):?><span><?=h($r['derece'])?></span><?php endif;?><?php if(!empty($r['yil'])):?><small><?=h($r['yil'])?></small><?php endif;?></li><?php endforeach;?></ul></section><?php endif;?>
  <?php if($foreign):?><section class="resume-section"><h2>Yabancı dil</h2><?php foreach($foreign as $r):?><div class="resume-language"><strong><?=h($r['dil_adi']??'')?></strong><?php if(!empty($r['dil_seviyesi'])):?><span class="chip"><?=h($r['dil_seviyesi'])?></span><?php endif;?></div><?php endforeach;?></section><?php endif;?>
  <?php if($certs):?><section class="resume-section"><h2>Sertifikalar</h2><?php foreach($certs as $r):?><div class="resume-cert"><strong><?=h($r['sertifika_adi']??'')?></strong><small><?=h(implode(' · ',array_filter([$r['kurum']??'',$r['yil']??''])))?></small></div><?php endforeach;?></section><?php endif;?>
 </div>
 <div class="resume-col">
  <?php if($languages):?><section class="resume-section"><h2>Teknik beceriler</h2><div class="resume-tags"><?php foreach($languages as $r):if(!empty($r['dil_adi'])):?><span class="chip"><?=h($r['dil_adi'])?></span><?php endif;endforeach;?></div></section><?php endif;?>
  <?php if($ides):?><section class="resume-section"><h2>Araçlar</h2><div class="resume-tags"><?php foreach($ides as $r):if(!empty($r['ide_adi'])):?><span class="chip"><?=h($r['ide_adi'])?></span><?php endif;endforeach;?></div></section><?php endif;?>
 </div>
 </div><hr class="rule"><?php endif;?>
 <div class="section" style="padding-bottom:0"><a class="text-link" href="../projeler.php">Çalışmalarıma göz at <?=uiIcon('fa-arrow-right','→')?></a></div>
 <?php contactBlock();?>
</main><?php endPage();?>
