<?php
/** @var array $config */
/** @var string $basePath */
?>

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta property="og:title" content="<?= htmlspecialchars($config['seo']['title']) ?>" />
    <meta property="og:url" content="https://top.ecotelecom.ru" />
    <meta property="og:image" content="https://top.ecotelecom.ru/img/logo_ecotelecom_g.png" />
    <title><?= htmlspecialchars($config['seo']['title']) ?></title>

    <meta name="description" content="<?= htmlspecialchars($config['seo']['description']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Poppins&family=Roboto&display=swap"
        rel="stylesheet" />

    <!-- <script src="https://kit.fontawesome.com/4af22d591d.js" crossorigin="anonymous" defer></script> -->







    <!-- <script src="https://unpkg.com/@popperjs/core@2" defer></script>
  <script src="https://unpkg.com/tippy.js@6" defer></script> -->
    <link rel="icon" href="<?= $basePath ?>/img/favicon.ico">

    <link rel="stylesheet" href="<?= $basePath ?>/index.css">

    <?php if (basename($_SERVER['SCRIPT_NAME']) !== 'tarif.php'): ?>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <script src="<?= $basePath ?>/js/index.js" defer></script>
    <script src="<?= $basePath ?>/js/channels.js" defer></script>
    <script src="<?= $basePath ?>/js/modal.js" defer></script>
    <script src="<?= $basePath ?>/slider.js" defer></script>
    <?php endif; ?>
    <script src="<?= $basePath ?>/js/phoneinput.js" defer></script>



</head>

<body class="campaign-<?= htmlspecialchars($campaign) ?>">
    <!-- Yandex.Metrika counter -->
    <!-- Yandex.Metrika -->
    <script type="text/javascript">
    (function(m, e, t, r, i, k, a) {
        m[i] = m[i] || function() {
            (m[i].a = m[i].a || []).push(arguments)
        };
        m[i].l = 1 * new Date();
        for (var j = 0; j < document.scripts.length; j++) {
            if (document.scripts[j].src === r) {
                return;
            }
        }
        k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(
            k, a)
    })
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

    ym(47175648, "init", {
        clickmap: true,
        trackLinks: true,
        accurateTrackBounce: true,
        webvisor: true
    });
    </script>
    <noscript>
        <div><img src="https://mc.yandex.ru/watch/47175648" style="position:absolute; left:-9999px;" alt="" /></div>
    </noscript>
    <!-- /Yandex.Metrika -->
    <script src="//code-ya.jivosite.com/widget/dIrCWbDFXD" async></script>
    <header class="header"
        <?php if (strpos($_SERVER['REQUEST_URI'], '/tarif.php') !== false) echo 'style="background: #1b8607; width: 100%"'; ?>>
        <div class="header-content">
            <div class="logo-header"></div>
            <div class="phone">
                <a style="text-decoration: none" class="phoneid" href="tel:+74995055551">+7 499 505-55-51</a>
            </div>

        </div>
    </header>