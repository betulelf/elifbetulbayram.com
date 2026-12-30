<?php
// Album entries are independent of blog posts and require no database changes.
// Only the three previously public photos are seeded; other archive files stay untouched.
function albumDefault(): array {
 return [
  ['id'=>'black-cay','file'=>'black-cay.jpg','caption'=>'Black Cay'],
  ['id'=>'luna','file'=>'luna.jpg','caption'=>'Luna'],
  ['id'=>'simba','file'=>'simba.jpg.jpg','caption'=>'Simba'],
 ];
}
function albumFile(): string { return __DIR__.'/data/fotograf_albumu.json'; }
function albumRead(): array {
 $path=albumFile();if(!is_file($path))return albumDefault();
 $raw=file_get_contents($path);$items=json_decode((string)$raw,true);
 if(!is_array($items))return [];
 return array_values(array_filter($items,fn($item)=>is_array($item)&&isset($item['id'],$item['file'])&&is_string($item['id'])&&is_string($item['file'])&&preg_match('~^(?:album/)?[a-zA-Z0-9._-]+\.(?:jpe?g|png|webp)$~i',$item['file'])&&!str_contains($item['file'],'..')));
}
function albumUpdate(callable $mutate): bool {
 $dir=dirname(albumFile());if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir))return false;
 $lock=fopen($dir.'/fotograf_albumu.lock','c');if(!$lock)return false;
 try{
  if(!flock($lock,LOCK_EX))return false;
  $items=$mutate(albumRead());$json=json_encode(array_values($items),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
  if($json===false)return false;
  $temp=tempnam($dir,'album-');if($temp===false)return false;
  if(file_put_contents($temp,$json)===false){@unlink($temp);return false;}
  @chmod($temp,0644);if(!rename($temp,albumFile())){@unlink($temp);return false;}return true;
 }finally{flock($lock,LOCK_UN);fclose($lock);}
}
