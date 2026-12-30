<?php
/**
 * Ortak admin üst çubuğu.
 * Sayfada çağırmadan önce $admin_page_title değişkeni tanımlanabilir.
 */
$admin_page_title = isset($admin_page_title) && $admin_page_title !== '' ? $admin_page_title : 'Yönetim Paneli';
$admin_current_file = basename($_SERVER['PHP_SELF'] ?? '');
$admin_menu_items = [
    ['href' => 'admin.php', 'icon' => 'fa-house', 'label' => 'Yönetim Paneli'],
    ['href' => 'proje.php', 'icon' => 'fa-folder-open', 'label' => 'Projeler'],
    ['href' => 'blog.php', 'icon' => 'fa-pen-nib', 'label' => 'Blog'],
    ['href' => 'fotograf_albumu.php', 'icon' => 'fa-images', 'label' => 'Fotoğraf Albümü'],
    ['href' => 'hakkimda.php', 'icon' => 'fa-user', 'label' => 'Hakkımda'],
    ['href' => 'egitim.php', 'icon' => 'fa-graduation-cap', 'label' => 'Eğitimler'],
    ['href' => 'sertifika.php', 'icon' => 'fa-certificate', 'label' => 'Sertifikalar'],
    ['href' => 'dil_yonetimi.php', 'icon' => 'fa-language', 'label' => 'Diller'],
    ['href' => 'programlama_dilleri.php', 'icon' => 'fa-code', 'label' => 'Teknik beceriler'],
    ['href' => 'ide_yonetimi.php', 'icon' => 'fa-laptop-code', 'label' => 'Araçlar'],
    ['href' => 'site_ayarlari.php', 'icon' => 'fa-gear', 'label' => 'Site Ayarları'],
];
?>
<header class="ebb-admin-topbar">
    <div class="ebb-admin-topbar__left">
        <a href="admin.php" class="ebb-admin-topbar__dashboard" aria-label="Yönetim paneline dön">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <span>Panel</span>
        </a>
        <span class="ebb-admin-topbar__divider" aria-hidden="true"></span>
        <strong class="ebb-admin-topbar__title"><?php echo htmlspecialchars($admin_page_title, ENT_QUOTES, 'UTF-8'); ?></strong>
    </div>

    <div class="ebb-admin-topbar__right">
        <a href="../index.php" class="ebb-admin-topbar__site" target="_blank" rel="noopener noreferrer">
            <i class="fa-solid fa-globe" aria-hidden="true"></i>
            <span>Siteyi Görüntüle</span>
        </a>
        <button class="ebb-admin-menu-toggle" id="ebbAdminMenuToggle" type="button" aria-label="Yönetim menüsünü aç" aria-controls="ebbAdminDrawer" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>
        <span class="ebb-admin-topbar__profile admin-monogram" aria-label="Elif Betül Bayram">EB</span>
    </div>
</header>

<div class="ebb-admin-drawer-overlay" id="ebbAdminDrawerOverlay" hidden></div>
<aside class="ebb-admin-drawer" id="ebbAdminDrawer" aria-hidden="true" inert>
    <div class="ebb-admin-drawer__head">
        <div>
            <span class="ebb-admin-drawer__logo">elifbetulbayram<span>.com</span></span>
            <strong>Yönetim Paneli</strong>
            <small>Elif Betül Bayram</small>
        </div>
        <button type="button" class="ebb-admin-drawer__close" id="ebbAdminDrawerClose" aria-label="Menüyü kapat">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <nav class="ebb-admin-drawer__nav" aria-label="Yönetim modülleri">
        <?php foreach ($admin_menu_items as $item):
            $active = $admin_current_file === $item['href'];
        ?>
            <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>" class="<?= $active ? 'is-active' : '' ?>" <?= $active ? 'aria-current="page"' : '' ?>>
                <i class="fa-solid <?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                <span><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="ebb-admin-drawer__footer">
        <a href="../index.php" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> Siteyi Aç</a>
        <a href="logout.php" class="danger"><i class="fa-solid fa-right-from-bracket"></i> Güvenli Çıkış</a>
    </div>
</aside>
<script>
(function () {
    const toggle = document.getElementById('ebbAdminMenuToggle');
    const drawer = document.getElementById('ebbAdminDrawer');
    const close = document.getElementById('ebbAdminDrawerClose');
    const overlay = document.getElementById('ebbAdminDrawerOverlay');
    if (!toggle || !drawer || !overlay) return;

    const openDrawer = () => {
        overlay.hidden = false;
        requestAnimationFrame(() => {
            drawer.classList.add('is-open');
            overlay.classList.add('is-open');
        });
        drawer.setAttribute('aria-hidden', 'false');
        drawer.inert = false;
        close?.focus();
        toggle.setAttribute('aria-expanded', 'true');
        document.body.classList.add('ebb-admin-drawer-open');
    };
    const closeDrawer = () => {
        drawer.classList.remove('is-open');
        overlay.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        drawer.inert = true;
        if (drawer.contains(document.activeElement)) toggle.focus();
        toggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('ebb-admin-drawer-open');
        setTimeout(() => { if (!overlay.classList.contains('is-open')) overlay.hidden = true; }, 240);
    };
    toggle.addEventListener('click', () => drawer.classList.contains('is-open') ? closeDrawer() : openDrawer());
    close?.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });
})();
</script>
