<?php
session_start();
require_once __DIR__.'/db.php';require_once __DIR__.'/../assets/public.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$isAdmin=!empty($_SESSION['admin_login']);
$p=$id? (rows($db,$isAdmin?'SELECT * FROM projeler WHERE id=?':"SELECT * FROM projeler WHERE id=? AND durum='yayinda'",[$id])[0]??null):null;
if(!$p){http_response_code(404);startPage('Proje bulunamadı','Aradığınız proje mevcut değil.','portfolio');?><main id="main" class="shell page-intro"><h1>Proje bulunamadı.</h1><a class="button" href="../projeler.php">Portföye dön</a></main><?php endPage();exit;}
$category=projectCategory($p);$title=$p['proje_adi'];if(($p['durum']??'')!=='yayinda')header('X-Robots-Tag: noindex');
startPage($title,excerpt($p['kisa_aciklama']??''),'portfolio','admin/proje_detay.php?id='.$id);
?><main class="shell detail" id="main"><a class="text-link" href="../projeler.php">← Portföy</a><div class="detail-head"><div class="detail-meta"><?php if($category):?><span class="chip"><?=h($category)?></span><?php endif;?><?php if(($p['durum']??'')!=='yayinda'):?><span class="chip">Yönetici önizlemesi</span><?php endif;?></div><h1 class="detail-title"><?=h($title)?></h1><p class="lead"><?=h($p['kisa_aciklama']??'')?></p></div><?php gallery(publishedGallery($db,$p,'project'),$title);?><div class="actions"><?php foreach(['canli_link'=>'Canlı site','github_link'=>'GitHub'] as $key=>$label):if($link=webUrl($p[$key]??'')):?><a class="button" href="<?=h($link)?>" target="_blank" rel="noopener noreferrer"><?=h($label)?> ↗</a><?php endif;endforeach;?></div><article class="rich reading"><?=$p['icerik']??''?></article></main><?php endPage();?>
