<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <title>Sociales BioBioChile</title>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="https://www.biobiochile.cl/assets/biobiochile/img/icons/icon-16x16.png">
    <link rel="stylesheet" href="https://libs.biobiochile.cl/bbcl/fontawesome-pro-5.0.9/css/fontawesome-all.min.css" />
    <link rel="stylesheet" href="//libs.biobiochile.cl/bbcltv-2019/bootstrap-4.2.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/header.css">



    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Script de anuncios   -->
    <script>
        window.googletag = window.googletag || { cmd: [] };
    </script>

    <script async src="https://securepubads.g.doubleclick.net/tag/js/gpt.js"></script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3BDD380GND"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-3BDD380GND');
    </script>
    <script>
        var googletag = googletag || {}
        googletag.cmd = googletag.cmd || []

        googletag.cmd.push(function () {
            googletag.pubads().enableSingleRequest()
            googletag.pubads().setTargeting('tipo', 'landing-social')
            googletag.pubads().collapseEmptyDivs()
            googletag.pubads().setCentering(true)
            googletag.pubads().enableLazyLoad({
                fetchMarginPercent: 200,
                renderMarginPercent: 200,
                mobileScaling: 1.0
            });
            googletag.enableServices()
        })
    </script>


    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <div class="ad-top-wrapper">
        <div id="ad_top" class="ad-cabecera mx-auto my-2" style="display: none;">
            <script>
                googletag.cmd.push(() => {
                    googletag.defineSlot('/1098385/biobiocl/ad_top', [], 'ad_top')
                        .defineSizeMapping(googletag.sizeMapping()
                            .addSize([992, 0], [970, 90])
                            .addSize([0, 0], [320, 100])
                            .build())
                        .addService(googletag.pubads());
                    googletag.display("ad_top");
                });
            </script>
        </div>
    </div>


    <header>
        <div class="bbcl-logo">
            <a href="https://www.canal9.cl//">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/sociales-biobio-header.png">
            </a>
        </div>

        <?php if (!is_front_page()): ?>
            <div class="sociales-logo">
                <a href="<?php echo home_url('/'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/sociales-logo.png"
                        alt="Sociales BioBio">
                </a>
            </div>
        <?php endif; ?>

        <!-- BOTÓN BURGER (solo móvil) -->
        <button class="burger-btn" id="burgerToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- HEADER ESCRITORIO ITEMS PLEGADOS-->
        <div class="header-right">

            <!-- BUSCADOR DESKTOP PLEGABLE -->
            <div class="search-desktop" id="searchDesktop" style="width: 222px;">
                <form action="<?php echo home_url('/'); ?>" method="get">
                    <div class="input-group desktop">
                        <input type="text" name="s" placeholder="Buscar evento" class="input-buscar">
                        <button class="btn-buscar">Buscar</button>
                    </div>
                </form>
            </div>

            <button class="search-icon" id="searchToggle">
                <i class="fal fa-search"></i>
            </button>

            <span class="header-divider"></span>

            <nav class="rrss-menu" id="rrssMenu">
                <a href="https://www.facebook.com/BioBioTV/" target="_blank"><svg class="icon" style="color: white;"><use href="#icon-facebook"></use></svg></a>
                <a href="https://www.twitter.com/canal9biobiotv" target="_blank"><svg class="icon" style="color: white;"><use href="#icon-x"></use></svg></a>
                <a href="https://www.instagram.com/canal9biobiotv/" target="_blank"><svg class="icon" style="color: white;"><use href="#icon-instagram"></use></svg></a>
                <a href="https://www.youtube.com/@canal9biobiotv" target="_blank"><svg class="icon" style="color: white;"><use href="#icon-youtube"></use></svg></a>
                <a href="https://open.spotify.com/search/Canal%209%20B%C3%ADo%20B%C3%ADo/podcastAndEpisodes" target="_blank"><i class="fab fa-spotify" style="color: white; font-size: 16px;"></i></a>
            </nav>

        </div>

    </header>
    <!-- Overlay oscuro -->
    <div id="menuOverlay" class="menu-overlay"></div>

    <!-- Menú lateral -->
    <div id="sideMenu" class="side-menu">

        <div class="side-menu-header">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/sociales-logo.png" class="side-logo">
            <button id="closeMenu" class="close-btn">✕</button>
        </div>

        <div class="side-menu-content">

            <section class="buscador-container mobile-search">
                <form class="buscador-form" action="<?php echo home_url('/'); ?>" method="get">
                    <div class="input-group">
                        <span class="icono-buscar"><i class="fal fa-search"></i></span>
                        <input type="text" placeholder="Buscar evento" name="s" class="input-buscar" />
                        <button type="submit" class="btn-buscar">Buscar</button>
                    </div>
                </form>
            </section>

            <div class="mobile-rrss">
                <a href="https://www.facebook.com/BioBioTV/" target="_blank"><svg class="icon" style="color: white; width: 10px; height: 19px;"><use href="#icon-facebook"></use></svg></a>
                <a href="https://www.twitter.com/canal9biobiotv" target="_blank"><svg class="icon" style="color: white; width: 18px; height: 16px;"><use href="#icon-x"></use></svg></a>
                <a href="https://www.instagram.com/canal9biobiotv/" target="_blank"><svg class="icon" style="color: white; width: 17px; height: 19px;"><use href="#icon-instagram"></use></svg></a>
                <a href="https://www.youtube.com/@canal9biobiotv" target="_blank"><svg class="icon" style="color: white; width: 22px; height: 19px;"><use href="#icon-youtube"></use></svg></a>
                <a href="https://open.spotify.com/search/Canal%209%20B%C3%ADo%20B%C3%ADo/podcastAndEpisodes" target="_blank"><i class="fab fa-spotify" style="color: white; font-size: 19px;"></i></a>
            </div>

        </div>

    </div>

    <div style="position:absolute; width:0; height:0; overflow:hidden;">
        <?php echo file_get_contents(get_template_directory() . '/assets/svg/iconos-rss.svg'); ?>
    </div>