<?php
session_start(); // Oturumu başlat
session_destroy(); // Bilgisayardaki tüm giriş mühürlerini (Session) yok et
$_SESSION = [];
session_unset();
session_destroy();
header("Location: login.php"); // Kullanıcıyı tekrar giriş ekranına fırlat
exit();
