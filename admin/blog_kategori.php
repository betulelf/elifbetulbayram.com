<?php
require_once 'db.php';

if (!isset($db)) {
    die("Veritabanı bağlantısı kurulamadı. db.php dosyasını kontrol et.");
}

$izinli_kategoriler = ['Blog', 'Kitaplar', 'Filmler', 'Diziler', 'Tarif Defteri'];
$kategori = $_GET['kategori'] ?? 'Blog';

if (!in_array($kategori, $izinli_kategoriler)) {
    header("Location: elifinblogu.php");
    exit();
}

$sorgu = $db->prepare("SELECT * FROM blog_yazilari WHERE kategori = ? AND durum = 'yayinda' ORDER BY id DESC");
$sorgu->execute([$kategori]);
$yazilar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($kategori) ?> | Elif'in Blogu</title>
    <meta name="description" content="<?= htmlspecialchars($kategori) ?> kategorisindeki blog yazıları, kitap, film, dizi ve tarif içerikleri. Elif Betül Bayram kişisel blog sayfası.">
    <meta name="keywords" content="<?= htmlspecialchars($kategori) ?>, Elif'in Blogu, Elif Betül Bayram, blog, kitaplar, filmler, diziler, tarif defteri">
    <meta name="author" content="Elif Betül Bayram">
    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://elifbetulbayram.com/admin/blog_kategori.php?kategori=<?= urlencode($kategori) ?>">

    <meta property="og:title" content="<?= htmlspecialchars($kategori) ?> | Elif'in Blogu">
    <meta property="og:description" content="<?= htmlspecialchars($kategori) ?> kategorisindeki içerikleri keşfedin.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://elifbetulbayram.com/admin/blog_kategori.php?kategori=<?= urlencode($kategori) ?>">
    <meta property="og:image" content="https://elifbetulbayram.com/images/logo.png">
    <meta property="og:site_name" content="Elif Betül Bayram">
    <meta property="og:locale" content="tr_TR">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($kategori) ?> | Elif'in Blogu">
    <meta name="twitter:description" content="<?= htmlspecialchars($kategori) ?> kategorisindeki içerikleri keşfedin.">
    <meta name="twitter:image" content="https://elifbetulbayram.com/images/logo.png">
    <link rel="stylesheet" href="elifinblogu.css?v=48">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" rel="stylesheet">

    <style>
        /* =========================================================
           SADECE blog_kategori.php OKUMA ALANI GENİŞLETME
           Yapıyı ve mevcut class isimlerini bozmadan çalışır.
           ========================================================= */
        .main-content .blog-section {
            width: 100% !important;
            max-width: 100% !important;
        }

        .main-content .blog-section>.card-container {
            display: grid !important;
            grid-template-columns: 1fr !important;
            width: 100% !important;
            max-width: 100% !important;
            gap: 24px !important;
            margin: 0 !important;
        }

        .main-content .blog-section>.card-container>.card {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            display: block !important;
        }

        .main-content .blog-section .kart-link {
            display: grid !important;
            grid-template-columns: 280px minmax(0, 1fr) !important;
            width: 100% !important;
            min-height: 260px !important;
            height: auto !important;
            color: inherit !important;
            text-decoration: none !important;
        }

        .main-content .blog-section .kart-link>div:first-child {
            height: 100% !important;
            min-height: 260px !important;
        }

        .main-content .blog-section .kart-link>div:first-child img {
            width: 280px !important;
            height: 100% !important;
            min-height: 260px !important;
            object-fit: cover !important;
            display: block !important;
            border-radius: 18px 0 0 18px !important;
        }

        .main-content .blog-section .kart-link>.card-content {
            width: 100% !important;
            min-width: 0 !important;
            padding: 30px !important;
            display: flex !important;
            flex-direction: column !important;
            text-align: left !important;
        }

        .main-content .blog-section .card-content p {
            display: block !important;
            overflow: visible !important;
            -webkit-line-clamp: unset !important;
            line-clamp: unset !important;
            -webkit-box-orient: unset !important;
            max-height: none !important;
            line-height: 1.75 !important;
            font-size: 0.96rem !important;
            color: var(--muted) !important;
            margin: 16px 0 20px !important;
        }

        .main-content .blog-section .devamini-oku {
            margin-top: auto !important;
            align-self: flex-start !important;
        }

        @media (max-width: 900px) {
            .main-layout {
                grid-template-columns: 1fr !important;
                width: min(100% - 26px, 900px) !important;
            }

            .main-content .blog-section .kart-link {
                display: flex !important;
                flex-direction: column !important;
                min-height: unset !important;
            }

            .main-content .blog-section .kart-link>div:first-child,
            .main-content .blog-section .kart-link>div:first-child img {
                width: 100% !important;
                height: 190px !important;
                min-height: 190px !important;
                border-radius: 18px 18px 0 0 !important;
            }
        }

        /* Inline style temizliği - sadece bu sayfa */
        .top-banner-link {
            color: #fff !important;
            margin-left: 10px !important;
            text-decoration: none !important;
        }

        .category-empty-state {
            color: #7f8c8d !important;
            font-style: italic !important;
        }

        .sidebar-card-label {
            font-size: 12px !important;
            font-weight: bold !important;
            display: block !important;
            margin-bottom: 5px !important;
        }

        .label-book {
            color: #e74c3c !important;
        }

        .label-movie {
            color: #3498db !important;
        }

        .label-recipe {
            color: #2ecc71 !important;
        }
    </style>

</head>

<body>

    <div id="top-banner">
        <a href="https://www.instagram.com/elifbetulbayram/" target="_blank" class="top-banner-link"><i class="fa-brands fa-instagram"></i> Instagram</a>
        <a href="https://www.upwork.com/freelancers/~019320eafc6fd38f4e" target="_blank" class="top-banner-link"><i class="fa-brands fa-upwork"></i> Upwork</a>
        <a href="https://github.com/betulelf" target="_blank" class="top-banner-link"><i class="fa-brands fa-github"></i> GitHub</a>
        <a href="https://armut.com/freelance-yazilimci" target="_blank" class="top-banner-link"><i class="fa-solid fa-laptop"></i></i> Armut</a>
    </div>

    <header class="navbar">
        <div class="container nav-inner">
            <a href="elifinblogu.php" class="brand">
                <span class="brand-logo">EBB</span>
                <span>Elif'in Blogu</span>
            </a>
            <nav class="menu">
                <a href="blog_kategori.php?kategori=Blog">Yazılar</a>
                <a href="blog_kategori.php?kategori=Tarif Defteri">Tarif Defteri</a>
                <a href="blog_kategori.php?kategori=Kitaplar">Kitaplar</a>
                <a href="blog_kategori.php?kategori=Filmler">Filmler</a>
                <a href="blog_kategori.php?kategori=Diziler">Diziler</a>
                <a href="../index.php#hakkimda">Hakkımda</a>
                <a href="../index.php#iletisim">İletişim</a>
            </nav>
            <button class="hamburger" aria-label="Menü">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <div class="main-layout">
        <div class="main-content">

            <section class="blog-section">
                <h2><?= htmlspecialchars($kategori) ?></h2>

                <div class="card-container">
                    <?php if (empty($yazilar)): ?>
                        <p class="category-empty-state">
                            Bu kategoride henüz yayınlanmış içerik yok.
                        </p>
                    <?php else: ?>
                        <?php foreach ($yazilar as $yazi): ?>
                            <div class="card">
                                <a href="blog_detay.php?id=<?= htmlspecialchars($yazi['id']) ?>"
                                    class="kart-link">

                                    <div>
                                        <img src="images/<?= !empty($yazi['kapak_gorseli']) ? htmlspecialchars($yazi['kapak_gorseli']) : 'default-blog.jpg'; ?>"
                                            alt="<?= htmlspecialchars($yazi['baslik']) ?>">
                                    </div>

                                    <div class="card-content">
                                        <h3><?= htmlspecialchars($yazi['baslik']) ?></h3>
                                        <span class="kategori-etiket">#<?= htmlspecialchars($yazi['kategori']) ?></span>
                                        <p><?= htmlspecialchars($yazi['kisa_aciklama']) ?></p>
                                        <span class="devamini-oku">
                                            Devamını Oku &raquo;
                                        </span>
                                    </div>

                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>

        </div>

        <aside class="sidebar">
            <div class="widget">
                <img src="images/AUZEF-PROFIL-RESMIM.jpg" alt="" class="profile-images" />
                <a href="biyografi.html " target="_blank">
                    <h3>Hakkımda</h3>
                </a>
                <p>Merhaba! Ben Elif...</p>
            </div>

            <div class="widget">
                <h3>Son Yazılar</h3>
                <ul>
                    <?php
                    // En son eklenen 1 adet Kitap içeriğini çekiyoruz
                    $sorgu_son_kitap = $db->query("SELECT * FROM blog_yazilari WHERE kategori = 'Kitaplar' ORDER BY id DESC LIMIT 1");
                    $son_kitap = $sorgu_son_kitap->fetch(PDO::FETCH_ASSOC);


                    if ($son_kitap): ?>
                        <li>
                            <div class="card">
                                <span class="sidebar-card-label label-book">📖 Bu Ay Ne Okudum?</span>
                                <img src="images/<?= !empty($son_kitap['kapak_gorseli']) ? htmlspecialchars(basename($son_kitap['kapak_gorseli'])) : 'default-blog.jpg'; ?>"
                                    alt="<?= htmlspecialchars($son_kitap['baslik']) ?>">
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($son_kitap['baslik']); ?></h3>
                                    <p><?php echo htmlspecialchars(mb_substr(strip_tags($son_kitap['kisa_aciklama']), 0, 80, 'UTF-8')) . '...'; ?></p>
                                    <a href="blog_detay.php?id=<?php echo $son_kitap['id']; ?>">İncelemeyi Oku &raquo;</a>
                                </div>
                            </div>
                        </li>
                    <?php endif; ?>


                    <?php
                    // Filmler kategorisinden tamamen rastgele 1 içerik seçiyoruz (Sayfa yenilendikçe değişir)
                    $sorgu_rastgele_film = $db->query("SELECT * FROM blog_yazilari WHERE kategori = 'Filmler' ORDER BY RAND() LIMIT 1");
                    $rastgele_film = $sorgu_rastgele_film->fetch(PDO::FETCH_ASSOC);

                    if ($rastgele_film): ?>
                        <li>
                            <div class="card">
                                <span class="sidebar-card-label label-movie">🎬 Bu Ay Ne İzledim?</span>
                                <img src="images/<?php echo !empty($rastgele_film['kapak_gorseli']) ? $rastgele_film['kapak_gorseli'] : 'default-film.jpg'; ?>" alt="Film Görseli" />
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($rastgele_film['baslik']); ?></h3>
                                    <p><?php echo htmlspecialchars(mb_substr(strip_tags($rastgele_film['kisa_aciklama']), 0, 80, 'UTF-8')) . '...'; ?></p>
                                    <a href="blog_detay.php?id=<?php echo $rastgele_film['id']; ?>">Yorumu Oku &raquo;</a>
                                </div>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php
                    // En son eklenen 1 adet Tarif Defteri içeriğini çekiyoruz
                    $sorgu_son_tarif = $db->query("SELECT * FROM blog_yazilari WHERE kategori = 'Tarif Defteri' ORDER BY id DESC LIMIT 1");
                    $son_tarif = $sorgu_son_tarif->fetch(PDO::FETCH_ASSOC);

                    if ($son_tarif): ?>
                        <li>
                            <div class="card">
                                <span class="sidebar-card-label label-recipe">🍪 Tarif Defterinden</span>
                                <img src="images/<?php echo !empty($son_tarif['kapak_gorseli']) ? $son_tarif['kapak_gorseli'] : 'default-tarif.jpg'; ?>" alt="Tarif Görseli" />
                                <div class="card-content">
                                    <h3><?php echo htmlspecialchars($son_tarif['baslik']); ?></h3>
                                    <p><?php echo htmlspecialchars(mb_substr(strip_tags($son_tarif['kisa_aciklama']), 0, 80, 'UTF-8')) . '...'; ?></p>
                                    <a href="blog_detay.php?id=<?php echo $son_tarif['id']; ?>">Tarife Git &raquo;</a>
                                </div>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="widget">
                <h3>Kategoriler</h3>
                <div class="tags">
                    <a href="blog_kategori.php?kategori=Blog"><span>#Blog</span></a>
                    <a href="blog_kategori.php?kategori=Kitaplar"><span>#Kitaplar</span></a>
                    <a href="blog_kategori.php?kategori=Filmler"><span>#Filmler</span></a>
                    <a href="blog_kategori.php?kategori=Diziler"><span>#Diziler</span></a>
                    <a href="blog_kategori.php?kategori=Tarif Defteri"><span>#Tarif Defteri</span></a>
                </div>
            </div>
        </aside>
    </div>

    <!-- Footer Bölümü -->
    <footer class="site-footer">
        <div class="footer-content">
            <p>© 2025 Elif'in Bloğu. Tüm hakları saklıdır.</p>
            <div class="social-icons">
                <a href="https://www.instagram.com/elifbetulbayram/" target="_blank">Instagram</a>
                <a href="https://www.upwork.com/freelancers/~019320eafc6fd38f4e" target="_blank">Upwork</a>
                <a href="https://github.com/betulelf" target="_blank">Github</a>
                <a href="https://armut.com/freelance-yazilimci" target="_blank">Armut</a>
                <a href="login.php" target="_blank">Admin</a>
            </div>
        </div>
    </footer>

    <script>
        const hamburger = document.querySelector(".hamburger");
        const menu = document.querySelector(".menu");
        hamburger?.addEventListener("click", () => {
            menu.classList.toggle("active");
        });
    </script>

</body>

</html>