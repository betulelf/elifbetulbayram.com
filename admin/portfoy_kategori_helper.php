<?php
function portfoyKategoriVar(PDO $db): bool {
    try { return (bool)$db->query("SHOW COLUMNS FROM projeler LIKE 'portfoy_kategorisi'")->fetch(PDO::FETCH_ASSOC); } catch(Throwable $e) { return false; }
}
function portfoyKategoriKaydet(PDO $db,int $id,$value): void {
    if (!portfoyKategoriVar($db)) return;
    $value=in_array($value,['Yazılım','UI/UX','Sanat','Diğer'],true)?$value:null;
    $st=$db->prepare('UPDATE projeler SET portfoy_kategorisi=? WHERE id=?');
    $st->execute([$value,$id]);
}
