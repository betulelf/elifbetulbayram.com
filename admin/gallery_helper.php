<?php
/** Shared gallery helpers for project/blog image sliders. */
function ebbEnsureGalleryTables(PDO $db): void {
    $db->exec("CREATE TABLE IF NOT EXISTS proje_gorselleri (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        proje_id INT NOT NULL,
        dosya_adi VARCHAR(255) NOT NULL,
        sira INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_proje (proje_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    $db->exec("CREATE TABLE IF NOT EXISTS blog_gorselleri (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        yazi_id INT NOT NULL,
        dosya_adi VARCHAR(255) NOT NULL,
        sira INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_yazi (yazi_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
}
function ebbGalleryRows(PDO $db, string $type, int $ownerId): array {
    $table = $type === 'blog' ? 'blog_gorselleri' : 'proje_gorselleri';
    $key = $type === 'blog' ? 'yazi_id' : 'proje_id';
    try {
        $stmt = $db->prepare("SELECT * FROM {$table} WHERE {$key}=? ORDER BY sira ASC, id ASC");
        $stmt->execute([$ownerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (Throwable $e) { return []; }
}
function ebbSaveGalleryUploads(PDO $db, string $type, int $ownerId, array $files, string $imageDir): array {
    $saved=[];
    if (empty($files['name']) || !is_array($files['name'])) return $saved;
    $table = $type === 'blog' ? 'blog_gorselleri' : 'proje_gorselleri';
    $key = $type === 'blog' ? 'yazi_id' : 'proje_id';
    $prefix = $type === 'blog' ? 'blog_gallery_' : 'proje_gallery_';
    $allowed=['jpg','jpeg','png','webp']; $max=5*1024*1024;
    if(!is_dir($imageDir)) @mkdir($imageDir,0755,true);
    $start=0;
    try{$st=$db->prepare("SELECT COALESCE(MAX(sira),-1)+1 FROM {$table} WHERE {$key}=?");$st->execute([$ownerId]);$start=(int)$st->fetchColumn();}catch(Throwable $e){}
    foreach($files['name'] as $i=>$name){
        $err=$files['error'][$i]??UPLOAD_ERR_NO_FILE; if($err!==UPLOAD_ERR_OK) continue;
        $tmp=$files['tmp_name'][$i]??''; $size=(int)($files['size'][$i]??0); $ext=strtolower(pathinfo((string)$name,PATHINFO_EXTENSION));
        if(!in_array($ext,$allowed,true)||$size<=0||$size>$max||!is_uploaded_file($tmp)) continue;
        $new=$prefix.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
        if(move_uploaded_file($tmp,rtrim($imageDir,'/\\').DIRECTORY_SEPARATOR.$new)){
            $ins=$db->prepare("INSERT INTO {$table} ({$key},dosya_adi,sira) VALUES (?,?,?)");
            $ins->execute([$ownerId,$new,$start++]); $saved[]=$new;
        }
    }
    return $saved;
}
function ebbDeleteGalleryForOwner(PDO $db,string $type,int $ownerId,string $imageDir): void {
    $table=$type==='blog'?'blog_gorselleri':'proje_gorselleri'; $key=$type==='blog'?'yazi_id':'proje_id';
    foreach(ebbGalleryRows($db,$type,$ownerId) as $row){$f=basename((string)($row['dosya_adi']??''));if($f&&is_file($imageDir.DIRECTORY_SEPARATOR.$f)) @unlink($imageDir.DIRECTORY_SEPARATOR.$f);} 
    try{$st=$db->prepare("DELETE FROM {$table} WHERE {$key}=?");$st->execute([$ownerId]);}catch(Throwable $e){}
}
function ebbDeleteGalleryItem(PDO $db,string $type,int $itemId,string $imageDir): void {
    $table=$type==='blog'?'blog_gorselleri':'proje_gorselleri';
    try{$st=$db->prepare("SELECT dosya_adi FROM {$table} WHERE id=?");$st->execute([$itemId]);$f=basename((string)$st->fetchColumn());if($f&&is_file($imageDir.DIRECTORY_SEPARATOR.$f))@unlink($imageDir.DIRECTORY_SEPARATOR.$f);$del=$db->prepare("DELETE FROM {$table} WHERE id=?");$del->execute([$itemId]);}catch(Throwable $e){}
}
?>
