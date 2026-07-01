<<?php

add_theme_support('post-thumbnails');
add_image_size('sociales-thumb', 119, 212, true); // EXACTO para el carrusel



function sociales_enqueue_assets() {

    $theme_url = get_template_directory_uri();

    wp_enqueue_style(
        'sociales-base',
        get_stylesheet_uri(),
        [],
        null
    );


    if (true) {

        wp_enqueue_style(
            'sociales-index',
            $theme_url . '/assets/css/index.css',
            [],
            null
        );

        wp_enqueue_style(
            'swiper-css',
            'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css'
        );

        wp_enqueue_script(
            'swiper-js',
            'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
            [],
            null,
            true
        );

        wp_enqueue_script(
            'index-js',
            $theme_url . '/assets/js/index.js',
            ['swiper-js'],
            null,
            true
        );
    }



    if (is_search()) {

        wp_enqueue_style(
            'buscar-css',
            $theme_url . '/assets/css/buscar.css',
            [],
            null
        );

        wp_enqueue_script(
            'buscar-js',
            $theme_url . '/assets/js/buscar.js',
            [],
            null,
            true
        );
    }



    if (is_singular('post')) {

        wp_enqueue_style(
            'evento-css',
            $theme_url . '/assets/css/evento.css',
            [],
            null
        );

        wp_enqueue_script(
            'evento-js',
            $theme_url . '/assets/js/evento.js',
            [],
            null,
            true
        );
    }

    wp_enqueue_style(
        'fa5',
        'https://libs.biobiochile.cl/bbcl/fontawesome-pro-5.0.9/css/fontawesome-all.min.css',
        [],
        null
    );

}

add_action('wp_enqueue_scripts', 'sociales_enqueue_assets');