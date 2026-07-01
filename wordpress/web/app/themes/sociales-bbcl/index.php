<?php
if ( is_404() ) {
    status_header(404);
    get_template_part( '404' );
    exit;
}
?>

<?php get_header(); ?>



<main class="main-layout">

    <div class="main-content">

        <div class="sociales-logo mx-auto">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/sociales-logo.png" alt="sociales-logo">
        </div>

        <div class="text-container mx-auto" style="display: none;">
            Ingresa el nombre del evento o palabra clave para buscar
        </div>

        <!-- BUSCADOR REAL DE WORDPRESS -->
        <section class="buscador-container" style="display: none;">
            <form class="buscador-form" action="<?php echo home_url('/'); ?>" method="get">
                <div class="input-group">
                    <span class="icono-buscar">
                        <i class="fal fa-search"></i>
                    </span>

                    <input type="text" placeholder="Buscar evento" name="s" class="input-buscar" />

                    <button type="submit" class="btn-buscar">Buscar</button>
                </div>
            </form>
        </section>

        <div class="text-revisa-los-ultimos mx-auto">
            Revisa los últimos eventos sociales
        </div>

        <!-- CARRUSEL -->

    <!-- CARRUSEL -->
<section class="eventos-section">

    <div class="swiper eventos-swiper">
        <div class="swiper-wrapper">

            <?php
            $eventos = new WP_Query([
                'post_type' => 'post',
                'posts_per_page' => 10
            ]);

            if ($eventos->have_posts()):
                while ($eventos->have_posts()):
                    $eventos->the_post();

                    if (has_post_thumbnail()) {
                        $img = get_the_post_thumbnail_url(get_the_ID(), 'sociales-thumb');
                    } else {
                        $img = get_template_directory_uri() . '/assets/img/default-evento.png';
                    }
                    ?>

                    <div class="swiper-slide">
                        <div class="evento-card">
                            <a href="<?php the_permalink(); ?>">
                                <img src="<?php echo esc_url($img); ?>"
                                     alt="<?php the_title_attribute(); ?>"
                                     class="evento-img">
                                <p class="evento-nombre"><?php the_title(); ?></p>
                            </a>
                        </div>
                    </div>

                    <?php
                endwhile;
                wp_reset_postdata();
            else:
                echo "<p>No hay eventos disponibles.</p>";
            endif;
            ?>

        </div><!-- /.swiper-wrapper -->

        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>

    </div><!-- /.swiper -->

</section>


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

    </div>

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

</main>

<?php get_footer(); ?>
