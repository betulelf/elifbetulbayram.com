<?php
session_start();
if (empty($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    http_response_code(403);
    exit('Yönetici oturumu gerekli.');
}
$portraitPreview=true;
require __DIR__.'/index_hakkimda.php';
