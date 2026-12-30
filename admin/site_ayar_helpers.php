<?php
function siteAyarDosyasi(): string
{
    return __DIR__ . '/data/site_ayarlari.json';
}

function varsayilanSiteAyarlari(): array
{
    return [
        'profil_goster' => true,
        'hakkimda_profil_goster' => true,
        'blog_sidebar_profil_goster' => true,
        'profil_resmi' => 'images/hero-profile.jpeg',
        'arka_plan_resmi' => '',
        'hero_ust_metin' => 'KİŞİSEL PORTFÖY & BLOG',
        'hero_isim' => 'Elif Betül',
        'hero_vurgu' => 'Bayram',
        'hero_alt_metin' => 'Sanat, yazılım ve insan üzerine.',
        'hero_aciklama' => 'Yazılım geliştiriyor, dijital deneyimler tasarlıyor; sanat, kültür ve insan üzerine araştırıyor ve yazıyorum.',
        'hero_lokasyon' => 'Denizli, Türkiye',
        'hero_lokasyon_goster' => true,
        'hero_buton_1' => 'Portföyümü incele',
        'iletisim_email' => 'elifbetul035@gmail.com',
        'iletisim_email_goster' => true,
        'iletisim_telefon' => '0506 427 55 22',
        'iletisim_telefon_goster' => true,
        'iletisim_lokasyon' => 'Denizli, Türkiye',
        'iletisim_lokasyon_goster' => true,
        'sosyal_github' => 'https://github.com/betulelf',
        'sosyal_github_goster' => true,
        'sosyal_instagram' => 'https://www.instagram.com/elifbetulbayram/',
        'sosyal_instagram_goster' => true,
        'sosyal_upwork' => 'https://www.upwork.com/freelancers/~019320eafc6fd38f4e',
        'sosyal_upwork_goster' => true,
        'sosyal_armut' => 'https://armut.com/freelance-yazilimci',
        'sosyal_armut_goster' => true,
        'admin_login_gorseli' => 'images/site-settings/lupitto-login.jpg',
    ];
}

function siteAyarlariOku(): array
{
    $defaults = varsayilanSiteAyarlari();
    $file = siteAyarDosyasi();
    if (!is_file($file)) {
        return $defaults;
    }
    $data = json_decode((string)file_get_contents($file), true);
    if (!is_array($data)) return $defaults;
    // Eski sunucu ayarlarında kalan silinmiş sosyal hesap gösterilmez.
    unset($data['sosyal_linkedin'], $data['sosyal_linkedin_goster']);
    return array_merge($defaults, $data);
}

function siteAyarlariYaz(array $settings): bool
{
    unset($settings['sosyal_linkedin'], $settings['sosyal_linkedin_goster']);
    $dir = dirname(siteAyarDosyasi());
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return false;
    }
    return file_put_contents(
        siteAyarDosyasi(),
        json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    ) !== false;
}

function siteGorseliYukle(string $field, string $prefix): ?string
{
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK || $_FILES[$field]['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Görsel yüklenemedi. Dosya en fazla 5 MB olabilir.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Yalnızca JPG, PNG veya WEBP yükleyebilirsin.');
    }
    $uploadDir = __DIR__ . '/images/site-settings';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('Görsel klasörü oluşturulamadı.');
    }
    $name = $prefix . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $uploadDir . '/' . $name)) {
        throw new RuntimeException('Görsel kaydedilemedi.');
    }
    return 'images/site-settings/' . $name;
}
