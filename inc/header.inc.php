<?php
/** @var array $config */
/** @var string $basePath */
?>

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta property="og:title" content="<?= htmlspecialchars($config['seo']['title']) ?>" />
    <meta property="og:url" content="https://promo.ecotelecom.ru" />
    <meta property="og:image" content="https://promo.ecotelecom.ru/img/logo_ecotelecom_g.png" />
    <title><?= htmlspecialchars($config['seo']['title']) ?></title>

    <meta name="description" content="<?= htmlspecialchars($config['seo']['description']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Poppins&family=Roboto&display=swap"
        rel="stylesheet" />

    <script src="https://kit.fontawesome.com/4af22d591d.js" crossorigin="anonymous" defer></script>
    <script src="//code-ya.jivosite.com/widget/dIrCWbDFXD" async></script>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />



    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <!-- <script src="https://unpkg.com/@popperjs/core@2" defer></script>
  <script src="https://unpkg.com/tippy.js@6" defer></script> -->
    <link rel="icon" href="<?= $basePath ?>/img/favicon.ico">

    <style>
    #styles-loading-screen {
        position: fixed;
        inset: 0;
        z-index: 20000;
        display: grid;
        place-items: center;
        background: #0b2d21;
    }

    #styles-loading-screen::after {
        content: "";
        width: 2.75rem;
        height: 2.75rem;
        border: 4px solid rgba(255, 255, 255, 0.28);
        border-top-color: #eff36c;
        border-radius: 50%;
        animation: styles-loading-spin 0.8s linear infinite;
    }

    html.styles-loaded #styles-loading-screen {
        display: none;
    }

    @keyframes styles-loading-spin {
        to {
            transform: rotate(360deg);
        }
    }
    </style>
    <link rel="preload" href="<?= $basePath ?>/index.css" as="style"
        onload="this.onload=null;this.rel='stylesheet';document.documentElement.classList.add('styles-loaded')"
        onerror="document.documentElement.classList.add('styles-loaded')">
    <noscript>
        <style>
        #styles-loading-screen {
            display: none !important;
        }
        </style>
        <link rel="stylesheet" href="<?= $basePath ?>/index.css">
    </noscript>

    <script src="<?= $basePath ?>/js/phoneinput.js" defer></script>
    <script src="<?= $basePath ?>/js/index.js" defer></script>
    <script src="<?= $basePath ?>/js/modal.js" defer></script>

    <script src="<?= $basePath ?>/slider.js" defer></script>
    <script src="<?= $basePath ?>/js/channels.js" defer></script>
    <!-- получаем ip адрес -->
    <script type="text/javascript">
    var userip;
    </script>
    <script type="text/javascript" src="https://www.l2.io/ip.js?var=userip"></script>
    <!-- Google Tag Manager -->
    <script>
    (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            "gtm.start": new Date().getTime(),
            event: "gtm.js"
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != "dataLayer" ? "&l=" + l : "";
        j.async = true;
        j.src = "https://www.googletagmanager.com/gtm.js?id=" + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, "script", "dataLayer", "GTM-NX2BBNR");
    </script>
    <!-- End Google Tag Manager -->
    <script src="//code.jivo.ru/widget/dIrCWbDFXD" async></script>

</head>

<body class="campaign-<?= htmlspecialchars($campaign) ?>">
    <div id="styles-loading-screen" aria-label="Загрузка страницы" role="status"></div>
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
    (function(m, e, t, r, i, k, a) {
        m[i] =
            m[i] ||
            function() {
                (m[i].a = m[i].a || []).push(arguments);
            };
        m[i].l = 1 * new Date();
        (k = e.createElement(t)),
        (a = e.getElementsByTagName(t)[0]),
        (k.async = 1),
        (k.src = r),
        a.parentNode.insertBefore(k, a);
    })(
        window,
        document,
        "script",
        "https://mc.yandex.ru/metrika/tag.js",
        "ym"
    );

    ym(49966909, "init", {
        clickmap: true,
        trackLinks: true,
        accurateTrackBounce: true,
        webvisor: true,
        params: {
            ip: userip
        },
    });
    </script>
    <noscript>
        <div>
            <img src="https://mc.yandex.ru/watch/49966909" style="position: absolute; left: -9999px" alt="" />
        </div>
    </noscript>
    <header class="header"
        <?php if (strpos($_SERVER['REQUEST_URI'], '/tarif.php') !== false) echo 'style="background: #1b8607; width: 100%"'; ?>>
        <div class="header-content">
            <div class="logo-header"></div>
            <div class="phone">
                <a style="text-decoration: none" class="phoneid" href="tel:+74995055551">+7 499 505-55-51</a>
            </div>

        </div>
    </header>