<?php
session_start();
if (empty($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) { header('Location: login.php'); exit; }
// 1. Veri tabanı bağlantısı
require_once __DIR__ . '/db.php';
if (!isset($db)) {
    die("Veritabanı bağlantısı kurulamadı. admin/db.php dosyasını kontrol et.");
}
// 2. Kayıtlı IDE'leri veri tabanından çekiyoruz
$sorgu = $db->query("SELECT * FROM kullanilan_ideler ORDER BY id DESC");
$ideler = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>EBB | IDE Yönetimi</title>
    <link rel="stylesheet" href="panel.css?v=42">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .menu-active {
            background: #415873;
            color: #fff;
            border-radius: 5px;
            padding: 10px 20px;
        }
    </style>

    <link rel="stylesheet" href="admin_header.css?v=1">
<link rel="stylesheet" href="admin-liquid.css?v=9">
</head>

<body class="liquid-admin">
    <?php $admin_page_title = 'IDE / Editörler'; require __DIR__ . '/admin_header.php'; ?>

    <div class="main-content">

        <div class="card">
            <h3 class="card-title"><i class="fa fa-desktop"></i> Canlı Önizleme Alanı</h3>
            <hr>
            <div class="onizleme-alani">
                <h2 class="onizleme-ide-adi" id="onizleme_ide_adi">IDE / Editör Önizlemesi...</h2>
                <p class="onizleme-ide-seviye" id="onizleme_ide_seviye">Deneyim Seviyesi...</p>
            </div>
        </div>

        <div class="card">
            <h3 class="card-title"><i class="fa fa-laptop-code"></i> Yeni IDE / Editör Ekle</h3>

            <form id="ideForm" action="ide_islem.php" method="POST">

                <div class="form-group">
                    <label class="form-label">IDE / Geliştirme Ortamı Adı:</label>
                    <input class="form-input" type="text" id="ide_adi_inp" name="ide_adi" placeholder="Örn: VS Code" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Hakimiyet / Deneyim Seviyesi (%):</label>
                    <input class="form-input" type="text" id="ide_sev_inp" name="ide_seviyesi" placeholder="Örn: 95" required>
                </div>

                <div class="form-group">
                    <label class="form-label">IDE İkon Sınıfı (Opsiyonel):</label>
                    <input class="form-input" type="text" name="ide_ikon" placeholder="Örn: fa-solid fa-laptop-code">
                </div>

                <button type="button" class="onizle-btn-ide">
                    <i class="fa fa-eye"></i> Taslağı Önizle
                </button>

                <button class="kaydet-btn-ide" type="submit" name="ide_kaydet">
                    <i class="fa fa-save"></i> İçeriği Yayınla
                </button>
            </form>
        </div>

        <div class="card">
            <h3>Kayıtlı IDE'ler ve Editörler</h3>
            <table class="table">
                <thead>
                    <tr class="table-baslik">
                        <th class="table-adi">ID</th>
                        <th class="table-adi">IDE Adı</th>
                        <th class="table-adi">Seviye</th>
                        <th class="table-adi">İkon Sınıfı</th>
                        <th class="table-adi">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ideler) > 0): ?>
                        <?php foreach ($ideler as $ide): ?>
                            <tr class="table-baslik">
                                <td class="table-adi"><?= $ide['id'] ?></td>
                                <td class="table-adi"><i class="<?= htmlspecialchars($ide['ide_ikon']) ?>"></i> <?= htmlspecialchars($ide['ide_adi']) ?></td>
                                <td class="table-adi">%<?= htmlspecialchars($ide['ide_seviyesi']) ?></td>
                                <td class="table-adi"><code><?= htmlspecialchars($ide['ide_ikon']) ?></code></td>
                                <td class="table-adi">
                                    <a href="ide_islem.php?sil_id=<?= $ide['id'] ?>" class="deleteButton"
                                        onclick="return confirm('Bu editörü silmek istediğinize emin misiniz?')">
                                        <i class="fa fa-trash"></i> Sil
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="table-data">Henüz kayıtlı bir IDE bulunmuyor.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <script>
        let onizleBtnIde = document.querySelector('.onizle-btn-ide');

        if (onizleBtnIde) {
            onizleBtnIde.addEventListener('click', function() {
                let ideVerisi = document.getElementById('ide_adi_inp').value;
                let seviyeVerisi = document.getElementById('ide_sev_inp').value;

                let onizlemeIde = document.getElementById('onizleme_ide_adi');
                let onizlemeSeviye = document.getElementById('onizleme_ide_seviye');

                if (onizlemeIde) {
                    onizlemeIde.innerHTML = ideVerisi || "IDE Adı Yazılmadı";
                }
                if (onizlemeSeviye) {
                    onizlemeSeviye.innerHTML = seviyeVerisi ? "Hakimiyet: %" + seviyeVerisi : "Seviye Yazılmadı";
                }

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    </script>
    <script>
        const hamburger = document.querySelector(".hamburger");
        const adminMenu = document.getElementById("adminMenu");


        if (hamburger && adminMenu) {
            hamburger.addEventListener("click", function() {
                adminMenu.classList.toggle("active");
            });
        }
    </script>


</body>

</html>