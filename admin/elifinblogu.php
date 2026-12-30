<?php
require_once __DIR__.'/db.php';require_once __DIR__.'/../assets/public.php';require_once __DIR__.'/album_helper.php';
$album=isset($_GET['sekme'])&&$_GET['sekme']==='album';
$posts=$album?[]:rows($db,"SELECT * FROM blog_yazilari WHERE durum='yayinda' ORDER BY id DESC");
$cats=array_values(array_unique(array_filter(array_map(fn($p)=>(string)($p['kategori']??''),$posts))));
sort($cats,SORT_NATURAL|SORT_FLAG_CASE);
startPage($album?'Fotoğraf Albümü':'Blog',$album?'Elif Betül Bayram’ın fotoğraf albümü.':'Kişisel yazılar, kitaplar, filmler, tarifler ve kültür üzerine notlar.','blog','admin/elifinblogu.php'.($album?'?sekme=album':''));
?><main class="shell" id="main">
<?php if(!$album):?><section data-filter-group data-page-size="10"><?php endif;?>
<div class="page-intro blog-page-head"><h1>Blog</h1><?php if(!$album):?><input type="search" class="search" data-search placeholder="Yazılarda ara…" aria-label="Blog yazılarında ara"><?php endif;?></div>
<nav class="blog-tabs" aria-label="Blog bölümleri"><a class="blog-tab" href="elifinblogu.php" <?=!$album?'aria-current="page"':''?>>Yazılar</a><a class="blog-tab" href="elifinblogu.php?sekme=album" <?=$album?'aria-current="page"':''?>>Fotoğraf Albümü</a></nav>
<?php if($album):
 $photos=[];foreach(albumRead() as $item){$src=imagePath($item['file']);if($src)$photos[]=['src'=>$src,'caption'=>(string)($item['caption']??'')];}
?><section class="section" aria-label="Fotoğraf albümü">
<?php if(!$photos):?><p class="empty">Henüz albüme fotoğraf eklenmedi.</p><?php else:?>
<div data-gallery data-album><div class="album-grid"><?php foreach($photos as $i=>$photo):?><button class="album-photo" type="button" data-gallery-src="<?=h($photo['src'])?>" data-caption="<?=h($photo['caption'])?>" aria-label="<?=h($photo['caption']!==''?$photo['caption'].' — fotoğrafı aç':'Fotoğraf '.($i+1).' — aç')?>"><img src="<?=h($photo['src'])?>" alt="<?=h($photo['caption']!==''?$photo['caption']:'Fotoğraf '.($i+1))?>" loading="lazy"><?php if($photo['caption']!==''):?><span><?=h($photo['caption'])?></span><?php endif;?></button><?php endforeach;?></div>
<dialog class="gallery-dialog"><div class="dialog-top"><span data-gallery-title>Fotoğraf Albümü</span><button type="button" class="icon-btn" data-close-gallery aria-label="Galeriyi kapat"><?=uiIcon('fa-xmark','×')?></button></div><img class="dialog-image" src="<?=h($photos[0]['src'])?>" alt="<?=h($photos[0]['caption'])?>"><div class="dialog-controls"><button type="button" class="icon-btn" data-prev aria-label="Önceki görsel"><?=uiIcon('fa-chevron-left','‹')?></button><span data-gallery-status aria-live="polite"></span><button type="button" class="icon-btn" data-next aria-label="Sonraki görsel"><?=uiIcon('fa-chevron-right','›')?></button></div></dialog></div><?php endif;?>
</section>
<?php else:?>
<div class="toolbar" style="margin:22px 0"><div class="filters" aria-label="Yazı kategorileri"><button class="filter" data-filter="" aria-pressed="true">Tümü</button><?php foreach($cats as $cat):?><button class="filter" data-filter="<?=h($cat)?>" aria-pressed="false"><?=h($cat)?></button><?php endforeach;?></div></div>
<div class="magazine" data-bento-list><?php foreach($posts as $i=>$p)magazinePost($p,$i,count($posts));?><p data-empty class="empty magazine-empty" <?=count($posts)?'hidden':''?>>Aramanıza uygun yayımlanmış yazı bulunmuyor.</p></div><div class="more-wrap"><button class="button" type="button" data-load-more hidden>Daha fazla yazı</button></div></section>
<?php endif;?>
</main><?php endPage();?>
