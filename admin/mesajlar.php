<?php
// Mesaj modülü kaldırıldı. Eski veritabanı kayıtları silinmez veya değiştirilmez.
session_start();
header('Location: '.(!empty($_SESSION['admin_login']) && $_SESSION['admin_login'] === true ? 'admin.php' : 'login.php'), true, 303);
exit;
