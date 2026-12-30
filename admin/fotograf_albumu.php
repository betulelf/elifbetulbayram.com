<?php
require_once __DIR__.'/guvenlik.php';
if(empty($_SESSION['admin_login'])||$_SESSION['admin_login']!==true){header('Location: login.php');exit;}
require_once __DIR__.'/album_helper.php';
function ae($value): string{return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!is_string($_POST['csrf_token']??null)||!csrf_kontrol($_POST['csrf_token'])){$error='Oturum doğrulanamadı. Sayfayı yenileyin.';}
 else{
  $action=$_POST['action']??'';
  try{
   if($action==='upload'){
    $file=$_FILES['photo']??null;
    if(!is_array($file)||($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK||!is_uploaded_file($file['tmp_name'])||$file['size']>8*1024*1024)throw new RuntimeException('En fazla 8 MB boyutunda bir JPG, PNG veya WEBP seçin.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    $dimensions=@getimagesize($file['tmp_name']);
    if(!isset($allowed[$mime])||$dimensions===false||$dimensions[0]*$dimensions[1]>40000000)throw new RuntimeException('Geçerli ve en fazla 40 megapiksel bir fotoğraf seçin.');
    $id=bin2hex(random_bytes(12));$name=$id.'.'.$allowed[$mime];$dir=__DIR__.'/images/album';
    if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir))throw new RuntimeException('Fotoğraf klasörü oluşturulamadı.');
    if(!move_uploaded_file($file['tmp_name'],$dir.'/'.$name))throw new RuntimeException('Fotoğraf yüklenemedi.');
    $caption=trim((string)($_POST['caption']??''));$caption=function_exists('mb_substr')?mb_substr($caption,0,140,'UTF-8'):substr($caption,0,140);
    if(!albumUpdate(function(array $items)use($id,$name,$caption){array_unshift($items,['id'=>$id,'file'=>'album/'.$name,'caption'=>$caption]);return $items;})){@unlink($dir.'/'.$name);throw new RuntimeException('Albüm kaydedilemedi. Klasör yazma iznini kontrol edin.');}
   }elseif($action==='remove'||$action==='caption'){
    $id=(string)($_POST['id']??'');$caption=trim((string)($_POST['caption']??''));$caption=function_exists('mb_substr')?mb_substr($caption,0,140,'UTF-8'):substr($caption,0,140);
    if(!albumUpdate(function(array $items)use($action,$id,$caption){if($action==='remove')return array_values(array_filter($items,fn($i)=>$i['id']!==$id));foreach($items as &$item){if($item['id']===$id)$item['caption']=$caption;}unset($item);return $items;}))throw new RuntimeException('Albüm kaydedilemedi.');
   }else throw new RuntimeException('Geçersiz işlem.');
   header('Location: fotograf_albumu.php?durum=ok');exit;
  }catch(Throwable $e){$error=$e->getMessage();}
 }
}
$items=albumRead();$token=csrf_token();$admin_page_title='Fotoğraf Albümü';
?><!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Fotoğraf Albümü | Yönetim Paneli</title><link rel="stylesheet" href="admin_header.css?v=5"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"><style>
*{box-sizing:border-box}body{margin:0;background:#f5f7fa;color:#192331;font:15px/1.5 system-ui,sans-serif}main{max-width:1180px;width:calc(100% - 32px);margin:36px auto}h1{margin:0}h2{font-size:18px;margin:0 0 15px}.sub{color:#657384}.panel{border:1px solid #e0e5ec;background:#fff;margin:20px 0;padding:22px;border-radius:16px}.fields{display:flex;flex-wrap:wrap;align-items:end;gap:16px}.field{display:grid;gap:7px;flex:1;min-width:220px}label{font-weight:600;font-size:13px}input,button{font:inherit}input[type=text],input[type=file]{border:1px solid #d7dfe9;border-radius:10px;padding:10px;width:100%}button,.linkbtn{border:0;background:#27384f;color:white;border-radius:10px;padding:10px 16px;cursor:pointer;font-weight:600;text-decoration:none;display:inline-block}button.danger{background:#fbe8eb;color:#981c35}.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:16px}.item{background:#fff;border:1px solid #dce3ed;border-radius:15px;overflow:hidden}.item img{width:100%;height:195px;object-fit:cover}.item-body{padding:12px}.item-body form{display:flex;gap:8px;margin-top:9px}.item-body form input{min-width:0}.ok,.err{padding:12px 16px;border-radius:10px;background:#e2f8ee;color:#08784a}.err{background:#fce8eb;color:#a5243c}
</style><link rel="stylesheet" href="admin-liquid.css?v=9">
</head><body class="liquid-admin"><?php require __DIR__.'/admin_header.php';?><main><h1>Fotoğraf Albümü</h1><p class="sub">Blogun Fotoğraf Albümü sekmesinde gösterilen görselleri yönet. Albüme eklemek fotoğrafı herkese açık yapar.</p><a class="linkbtn" href="elifinblogu.php?sekme=album" target="_blank" rel="noopener">Albümü görüntüle ↗</a>
<?php if($error):?><p class="err"><?=ae($error)?></p><?php elseif(($_GET['durum']??'')==='ok'):?><p class="ok">Albüm güncellendi.</p><?php endif;?>
<section class="panel"><h2>Fotoğraf ekle</h2><form class="fields" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?=ae($token)?>"><input type="hidden" name="action" value="upload"><div class="field"><label for="photo">Fotoğraf (JPG, PNG, WEBP · en fazla 8 MB)</label><input id="photo" type="file" name="photo" required accept="image/jpeg,image/png,image/webp"></div><div class="field"><label for="caption">Açıklama (isteğe bağlı)</label><input id="caption" type="text" name="caption" maxlength="140"></div><button type="submit">Albüme ekle</button></form></section>
<div class="grid"><?php foreach($items as $item):?><article class="item"><img src="images/<?=ae(implode('/',array_map('rawurlencode',explode('/',$item['file']))))?>" alt="<?=ae($item['caption']??'')?>"><div class="item-body"><form method="post"><input type="hidden" name="csrf_token" value="<?=ae($token)?>"><input type="hidden" name="action" value="caption"><input type="hidden" name="id" value="<?=ae($item['id'])?>"><input type="text" name="caption" value="<?=ae($item['caption']??'')?>" maxlength="140" aria-label="Fotoğraf açıklaması"><button type="submit">Kaydet</button></form><form method="post" onsubmit="return confirm('Fotoğraf albümden kaldırılsın mı? Dosya sunucuda kalacak.')"><input type="hidden" name="csrf_token" value="<?=ae($token)?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?=ae($item['id'])?>"><button class="danger" type="submit">Albümden kaldır</button></form></div></article><?php endforeach;?></div></main></body></html>
