<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) { header('Location: login.php'); exit(); }
require_once __DIR__.'/db.php';
require_once __DIR__.'/gallery_helper.php';
ebbEnsureGalleryTables($db);
if(isset($_GET['sil_id'])&&is_numeric($_GET['sil_id'])){
    $id=(int)$_GET['sil_id'];
    ebbDeleteGalleryForOwner($db,'blog',$id,__DIR__.'/images');
    $st=$db->prepare('SELECT kapak_gorseli FROM blog_yazilari WHERE id=?');$st->execute([$id]);$cover=basename((string)$st->fetchColumn());
    $del=$db->prepare('DELETE FROM blog_yazilari WHERE id=?');$del->execute([$id]);
    if($cover&&is_file(__DIR__.'/images/'.$cover))@unlink(__DIR__.'/images/'.$cover);
}
header('Location: blog.php');exit();
