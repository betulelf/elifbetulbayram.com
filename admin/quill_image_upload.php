<?php
session_start();

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Yetkisiz işlem']);
    exit();
}

if (!isset($_FILES['quill_image']) || $_FILES['quill_image']['error'] !== 0) {
    echo json_encode(['success' => false, 'message' => 'Görsel yüklenemedi']);
    exit();
}

$izinli_uzantilar = ['jpg', 'jpeg', 'png', 'webp'];
$max_boyut = 2 * 1024 * 1024;

$dosya_adi = $_FILES['quill_image']['name'];
$gecici_yol = $_FILES['quill_image']['tmp_name'];
$dosya_boyutu = $_FILES['quill_image']['size'];

$uzanti = strtolower(pathinfo($dosya_adi, PATHINFO_EXTENSION));

if (!in_array($uzanti, $izinli_uzantilar)) {
    echo json_encode(['success' => false, 'message' => 'Sadece jpg, jpeg, png, webp yüklenebilir']);
    exit();
}

if ($dosya_boyutu > $max_boyut) {
    echo json_encode(['success' => false, 'message' => 'Görsel 2 MB’dan büyük olamaz']);
    exit();
}

$yeni_ad = 'quill_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $uzanti;
$hedef_yol = __DIR__ . '/images/' . $yeni_ad;

if (move_uploaded_file($gecici_yol, $hedef_yol)) {
    echo json_encode([
        'success' => true,
        'url' => 'images/' . $yeni_ad
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Dosya klasöre taşınamadı']);
}
