<?php get_header(); ?>

<div class="main-wrapper">
    <main class="main-layout">
        <div class="main-content">

            <!-- HEADER DE RESULTADOS -->
            <div class="main-header">
                <div class="resultados-busqueda-text">
                    Resultados de búsqueda
                </div>
                <div class="nombre-evento-busqueda">
                    “<?php echo get_search_query(); ?>”
                </div>
            </div>

            <!-- RESULTADOS -->
            <div class="resultados-busqueda">

                <?php if (have_posts()): ?>
                    <?php
                    $contador = 0;
                    while (have_posts()):
                        the_post();
                        $contador++;
                        ?>

                        <div class="evento-row">

                            <!-- INFO A LA IZQUIERDA -->
                            <a href="<?php the_permalink(); ?>" class="link-evento evento-info">
                                <div class="nombre-evento"><?php the_title(); ?></div>
                                <div class="fecha-evento">
                                    <?php echo get_the_date('l j F Y'); ?>
                                </div>
                            </a>

                            <!-- IMAGEN A LA DERECHA -->
                            <a href="<?php the_permalink(); ?>" class="link-evento evento-img">
                                <div class="img-evento">

                                    <?php
                                    $foto1 = get_field("foto1-imagen");

                                    if (!empty($foto1) && !empty($foto1['url'])) {
                                        echo '<img src="' . esc_url($foto1['url']) . '" alt="' . esc_attr(get_the_title()) . '">';

                                    } else {

                                        $content = get_the_content();
                                        preg_match('/<img[^>]+src=["\']([^"\']+)["\']/', $content, $match);

                                        if (!empty($match[1])) {
                                            echo '<img src="' . esc_url($match[1]) . '" alt="' . esc_attr(get_the_title()) . '">';
                                        }

                                        elseif (has_post_thumbnail()) {
                                            the_post_thumbnail('medium');
                                        }

                                        else {
                                            echo '<img src="' . get_template_directory_uri() . '/assets/img/default.jpg" alt="">';
                                        }
                                    }
                                    ?>

                                </div>
                            </a>


                        </div>

                        <?php
                        if ($contador === 2):
                            ?>
                            <div class="ad-middle1-container mx-auto" id="ad_middle1" style="display: none;">
                                <script>
                                    googletag.cmd.push(() => {
                                        googletag.defineSlot('/1098385/biobiocl/ad_middle1', [], 'ad_middle1')
                                            .defineSizeMapping(googletag.sizeMapping()
                                                .addSize([0, 0], [300, 400])
                                                .build())
                                            .addService(googletag.pubads());
                                        googletag.display("ad_middle1");
                                    });
                                </script>
                            </div>
                        <?php endif; ?>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p class="sin-resultados py-5"
                        style="text-align: center; display: flex; justify-content: center; align-items: center; opacity: 0.5;">
                        No se encontraron eventos para tu búsqueda.
                    </p>

                <?php endif; ?>


            </div>

            <!-- CARRUSEL TITULO -->
            <div class="text-revisa-los-ultimos">
                Revisa los últimos eventos sociales
            </div>

            <!-- CARRUSEL -->
            <section class="eventos-section">
                <div class="swiper eventos-swiper">
                    <div class="swiper-wrapper">

                        <?php
                        $recientes = new WP_Query([
                            'post_type' => 'post',
                            'posts_per_page' => 10
                        ]);

                        while ($recientes->have_posts()):
                            $recientes->the_post(); ?>

                            <div class="swiper-slide">
                                <a href="<?php the_permalink(); ?>" class="evento-card-carrusel">
                                    <?php the_post_thumbnail('medium'); ?>
                                    <p class="evento-nombre-carrusel"><?php the_title(); ?></p>
                                </a>
                            </div>

                        <?php endwhile;
                        wp_reset_postdata(); ?>

                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- BARRA DERECHA -->
    <aside class="ad-right-container">
        <div class="ad-right" id="ad_sky" style="display: none;">
            <script>
                googletag.cmd.push(() => {
                    googletag.defineSlot('/1098385/biobiocl/ad_sky', [], 'ad_sky')
                        .defineSizeMapping(googletag.sizeMapping()
                            .addSize([992, 0], [160, 600])
                            .build())
                        .addService(googletag.pubads());
                    googletag.display("ad_sky");
                });
            </script>
        </div>
    </aside>

</div>

<?php get_footer(); ?>