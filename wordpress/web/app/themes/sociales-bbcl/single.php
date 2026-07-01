<?php get_header(); ?>

<div class="main-wrapper">
    <main class="main-layout">
        <div class="main-content">

            <?php if (have_posts()):
                while (have_posts()):
                    the_post(); ?>

                    <!-- ARTICLE -->
                    <article class="main-article-container">
                        <section class="evento-layout">
                            <?php
                            $content = get_the_content();

                            // Encontrar todas las imágenes dentro del contenido
                            preg_match_all('/<img[^>]+>/i', $content, $matches);
                            $imagenes = $matches[0];

                            $galeria = [];

                            
                            foreach ($imagenes as $index => $imgTag) {

                                preg_match('/src=["\']([^"\']+)["\']/', $imgTag, $srcMatch);
                                $src = $srcMatch[1] ?? '';

                                $img_id = attachment_url_to_postid($src);

                                preg_match('/alt=["\']([^"\']*)["\']/', $imgTag, $altMatch);
                                $alt = $altMatch[1] ?? 'Persona';

                                // LEYENDA
                                $caption = $img_id ? wp_get_attachment_caption($img_id) : '';

                                $galeria[] = [
                                    'src' => $src,
                                    'alt' => $alt,
                                    'caption' => $caption
                                ];
                            }


                            // Limpiar contenido de imágenes para que NO aparezcan abajo
                            $content_sin_imagenes = preg_replace('/<figure.*?<\/figure>/s', '', $content);
                            $content_sin_imagenes = preg_replace('/<img[^>]+>/', '', $content_sin_imagenes);
                            ?>

                            <!-- Texto principal del evento -->
                            <article class="main-article">
                                <h1 class="article-title"><?php the_title(); ?></h1>

                                <p class="article-fecha">
                                    <?php echo get_the_date('l j F Y'); ?>
                                </p>

                                <div class="article-description">
                                    <?php echo wpautop($content_sin_imagenes); ?>
                                </div>
                            </article>

                            <!-- Galería dinámica -->
                            <div class="galeria-evento">
                                <?php 
                                for ($i = 1; $i <= 20; $i++): 
                                    
                                    
                                    $imagen = get_field("foto{$i}-imagen");
                                    if (!$imagen) continue; // si no hay imagen, pasar al siguiente

                                    $src = $imagen['url'];
                                    $alt = get_field("foto{$i}-nombre-apellido");      // nombre y apellido
                                    $contexto = get_field("foto{$i}-contexto"); // descripción/contexto
                                    $class = "foto{$i}";
                                ?>
                                    <div class="foto-item <?php echo $class; ?>">
                                        <div>
                                            <img src="<?php echo esc_url($src); ?>" alt="<?php echo esc_attr($alt); ?>">
                                        </div>
                                        
                                        <span class="numero-foto"><?php echo $i; ?></span>
                                        
                                        <p class="caption">
                                            <strong><?php echo esc_html($alt); ?></strong>
                                            <?php echo esc_html($contexto); ?>
                                        </p>
                                    </div>

                                <?php endfor; ?>
                            </div>


                        </section>
                    </article>

                <?php endwhile; endif; ?>

            <!-- ANUNCIO MIDDLE -->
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

        <!-- NAVEGACION ENTRE POSTS -->
        <section class="siguiente-evento">
            <div class="evento-nav-top">

                <!-- ANTERIOR -->
                <?php $prev = get_previous_post(); ?>
                <?php if ($prev): ?>
                    <a class="nav-btn prev" href="<?php echo get_permalink($prev->ID); ?>">
                        <span class="arrow">&lt;</span>
                        <div class="nav-text">
                            <p class="label">Anterior</p>
                            <p class="nombre"><?php echo $prev->post_title; ?></p>
                        </div>
                    </a>
                <?php endif; ?>

                <!-- SIGUIENTE -->
                <?php $next = get_next_post(); ?>
                <?php if ($next): ?>
                    <a class="nav-btn next" href="<?php echo get_permalink($next->ID); ?>">
                        <span class="arrow">&gt;</span>
                        <div class="nav-text">
                            <p class="label">Siguiente</p>
                            <p class="nombre"><?php echo $next->post_title; ?></p>
                        </div>
                    </a>
                <?php endif; ?>

            </div>
        </section>

        <!-- Últimos eventos -->
        <div class="text-revisa-los-ultimos mx-auto">
            Revisa los últimos eventos sociales
        </div>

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
                            $eventos->the_post(); ?>

                            <div class="swiper-slide">
                                <a href="<?php the_permalink(); ?>" class="evento-card">
                                    <?php the_post_thumbnail('medium'); ?>
                                    <p class="evento-nombre"><?php the_title(); ?></p>
                                </a>
                            </div>

                        <?php endwhile;
                        wp_reset_postdata();
                    endif; ?>

                </div>

            </div>
        </section>

    </main>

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