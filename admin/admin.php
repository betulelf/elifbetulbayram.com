<?php
session_start();
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/db.php';

function dashboardCount(PDO $db, string $table, string $where = ''): int
{
    try {
        $sql = "SELECT COUNT(*) FROM `{$table}`" . ($where ? " WHERE {$where}" : '');
        return (int) $db->query($sql)->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

$stats = [
    ['icon' => 'fa-briefcase', 'label' => 'Toplam Proje', 'value' => dashboardCount($db, 'projeler'), 'class' => 'pink'],
    ['icon' => 'fa-pen-nib', 'label' => 'Blog Yazısı', 'value' => dashboardCount($db, 'blog_yazilari'), 'class' => 'purple'],
    ['icon' => 'fa-graduation-cap', 'label' => 'Eğitim', 'value' => dashboardCount($db, 'egitim_bilgileri'), 'class' => 'blue'],
    ['icon' => 'fa-certificate', 'label' => 'Sertifika', 'value' => dashboardCount($db, 'sertifika_bilgileri'), 'class' => 'gold'],
    ['icon' => 'fa-code', 'label' => 'Teknoloji', 'value' => dashboardCount($db, 'programlama_diller'), 'class' => 'cyan'],
];

$modules = [
    'projects' => ['href' => 'proje.php', 'icon' => 'fa-briefcase', 'title' => 'Projeler', 'desc' => 'Portföy çalışmalarını yönet'],
    'blog' => ['href' => 'blog.php', 'icon' => 'fa-pen-nib', 'title' => 'Blog', 'desc' => 'Yazılarını ve içerikleri düzenle'],
    'album' => ['href' => 'fotograf_albumu.php', 'icon' => 'fa-images', 'title' => 'Fotoğraf Albümü', 'desc' => 'Albümdeki görselleri yönet'],
    'about' => ['href' => 'hakkimda.php', 'icon' => 'fa-user', 'title' => 'Hakkımda', 'desc' => 'Profil ve tanıtım içeriğini güncelle'],
    'education' => ['href' => 'egitim.php', 'icon' => 'fa-graduation-cap', 'title' => 'Eğitimler', 'desc' => 'Eğitim geçmişini yönet'],
    'certificates' => ['href' => 'sertifika.php', 'icon' => 'fa-certificate', 'title' => 'Sertifikalar', 'desc' => 'Sertifika kayıtlarını düzenle'],
    'languages' => ['href' => 'dil_yonetimi.php', 'icon' => 'fa-language', 'title' => 'Diller', 'desc' => 'Yabancı dil bilgilerini güncelle'],
    'technologies' => ['href' => 'programlama_dilleri.php', 'icon' => 'fa-code', 'title' => 'Teknik beceriler', 'desc' => 'Teknoloji kayıtlarını düzenle'],
    'tools' => ['href' => 'ide_yonetimi.php', 'icon' => 'fa-laptop-code', 'title' => 'Araçlar', 'desc' => 'IDE ve editör bilgilerini güncelle'],
    'settings' => ['href' => 'site_ayarlari.php', 'icon' => 'fa-gear', 'title' => 'Site Ayarları', 'desc' => 'Genel site ayarlarını düzenle'],
];

$orderFile = __DIR__ . '/data/dashboard_order.json';
$order = array_keys($modules);
if (is_file($orderFile)) {
    $saved = json_decode((string) file_get_contents($orderFile), true);
    if (is_array($saved)) {
        $valid = array_values(array_intersect($saved, array_keys($modules)));
        $missing = array_values(array_diff(array_keys($modules), $valid));
        if ($valid) {
            $order = array_merge($valid, $missing);
        }
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetim Paneli | Elif Betül Bayram</title>
    <link rel="stylesheet" href="admin.css?v=5">
    <link rel="stylesheet" href="admin_header.css?v=9">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="admin-liquid.css?v=9">
</head>
<body class="liquid-admin admin-home">
<?php $admin_page_title='Yönetim Paneli'; require __DIR__.'/admin_header.php'; ?>
<main class="admin-dashboard">
<section class="dashboard-intro">
        <h1>Hoş geldin, Elif.</h1>
    </section>

    <section class="stats-grid" aria-label="Site istatistikleri">
        <?php foreach ($stats as $stat): ?>
            <div class="stat-card <?= htmlspecialchars($stat['class']) ?>">
                <div class="stat-icon"><i class="fa-solid <?= htmlspecialchars($stat['icon']) ?>" aria-hidden="true"></i></div>
                <div>
                    <strong><?= number_format($stat['value'], 0, ',', '.') ?></strong>
                    <span><?= htmlspecialchars($stat['label']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="module-shell">
        <div class="section-heading">
            <div>
                <h2>Yönetim modülleri</h2>
                <p>Okları kullanarak kartların sırasını değiştirebilirsin.</p>
            </div>
            <button class="reset-order" id="resetOrder" type="button"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Sıfırla</button>
        </div>

        <div class="menu-grid" id="moduleGrid">
            <?php foreach ($order as $key): $module = $modules[$key]; ?>
                <article class="dash-card" data-key="<?= htmlspecialchars($key) ?>">
                    <button class="move-btn move-left" type="button" aria-label="Sola taşı"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                    <a class="card-main" href="<?= htmlspecialchars($module['href']) ?>">
                        <span class="card-icon"><i class="fa-solid <?= htmlspecialchars($module['icon']) ?>" aria-hidden="true"></i></span>
                        <span class="card-copy"><span class="card-title"><?= htmlspecialchars($module['title']) ?></span><small><?= htmlspecialchars($module['desc']) ?></small></span>
                    </a>
                    <button class="move-btn move-right" type="button" aria-label="Sağa taşı"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="save-status" id="saveStatus" aria-live="polite"></div>
    </section>

    <section class="quick-actions">
        <a href="../index.php" class="quick-card site-card" target="_blank" rel="noopener">
            <span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span><div><strong>Siteyi Görüntüle</strong><small>Canlı siteyi yeni sekmede aç</small></div>
        </a>
        <a href="logout.php" class="quick-card logout-card">
            <span><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i></span><div><strong>Güvenli Çıkış</strong><small>Yönetim oturumunu kapat</small></div>
        </a>
    </section>
</main>
<script>
(() => {
    const grid = document.getElementById('moduleGrid');
    const status = document.getElementById('saveStatus');
    const reset = document.getElementById('resetOrder');
    const defaultOrder = <?= json_encode(array_keys($modules), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

    const currentOrder = () => [...grid.querySelectorAll('.dash-card')].map(card => card.dataset.key);

    async function saveOrder(order) {
        status.textContent = 'Sıralama kaydediliyor...';
        try {
            const response = await fetch('dashboard_order.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                body: JSON.stringify({order})
            });
            const result = await response.json();
            if (!response.ok || !result.ok) throw new Error(result.message || 'Kayıt başarısız');
            status.textContent = '✓ Sıralama kaydedildi';
            setTimeout(() => status.textContent = '', 1800);
        } catch (error) {
            status.textContent = 'Sıralama kaydedilemedi. Sunucu yazma iznini kontrol et.';
        }
    }

    grid.addEventListener('click', (event) => {
        const button = event.target.closest('.move-btn');
        if (!button) return;
        const card = button.closest('.dash-card');
        if (button.classList.contains('move-left')) {
            const prev = card.previousElementSibling;
            if (prev) grid.insertBefore(card, prev);
        } else {
            const next = card.nextElementSibling;
            if (next) grid.insertBefore(next, card);
        }
        saveOrder(currentOrder());
    });

    reset.addEventListener('click', () => {
        const cards = new Map([...grid.children].map(card => [card.dataset.key, card]));
        defaultOrder.forEach(key => cards.get(key) && grid.appendChild(cards.get(key)));
        saveOrder(defaultOrder);
    });
})();
</script>
</body>
</html>
