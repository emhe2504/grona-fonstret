<?php get_header(); ?>

<main>

    <!-- Hero-delen av sidan -->
    <section class="hero">
        <?php
        //Hero-bilden
        $hero_image = get_theme_mod('hero_image');

        if ($hero_image) {
            echo wp_get_attachment_image(
                $hero_image,
                'full',
                false,
                ['alt' => 'Blommor för livets alla stunder']
            );
        }
        ?>

        <div class="hero-content">
            <h2>
                <span>Välkommen till</span>
                <?php bloginfo('name'); ?>
            </h2>
            <p><?php echo esc_html(get_theme_mod('start_subtitle', 'Blommor för livets alla stunder')); ?></p>
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('om-oss'))); ?>">Om oss</a>
        </div>
    </section>

    <!-- Välkomsttexten sidan -->
    <section class="welcome">

        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();
        ?>

                <h2><?php the_title(); ?></h2>

                <?php
                // Hämtar dekorationsbilden
                $decoration_image = get_theme_mod('decoration_image');

                if ($decoration_image) {
                    echo wp_get_attachment_image(
                        $decoration_image,
                        'full',
                        false,
                        ['alt' => '']
                    );
                }
                ?>

                <?php the_content(); ?>

        <?php
            }
        }
        ?>

    </section>

    <!-- Sektionen för bildkorten på sidan -->
    <section class="help">

        <h3><?php echo esc_html(get_theme_mod('start_sectionhead_one', 'Hur kan vi hjälpa dig?')); ?></h3>

        <?php
        $help_pages = [
            'blommor',
            'tjanster',
            'nyheter',
            'kontakt'
        ];
        ?>
        <div class="help-cards">

            <?php
            $help_query = new WP_Query([
                'post_type' => 'page',
                'post_status' => 'publish',
                'post_name__in' => [
                    'blommor',
                    'tjanster',
                    'nyheter',
                    'kontakt'
                ],
                'orderby' => 'post_name__in'
            ]);

            if ($help_query->have_posts()) {
                while ($help_query->have_posts()) {
                    $help_query->the_post();
            ?>

                    <article class="help-card">

                        <!-- Länk till respektive sida -->
                        <a href="<?php the_permalink(); ?>">

                            <!-- Kortets bild -->
                            <div class="help-card-image">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>

                            <!-- Sidans titel blir titel på kortet -->
                            <div class="help-card-content">
                                <h4><?php the_title(); ?></h4>

                                <!-- Undertitel hämtas från custom fields -->
                                <p>
                                    <?php echo esc_html(get_post_meta(get_the_ID(), 'page_subtitle', true)); ?>
                                </p>
                            </div>

                        </a>

                    </article>

            <?php
                }
                wp_reset_postdata();
            }
            ?>

        </div>

    </section>


    <!-- Sektionen för nyhetskorten på sidan -->
    <section class="news">

        <h3><?php echo esc_html(get_theme_mod('start_sectionhead_two', 'Aktuellt just nu')); ?></h3>

        <div class="news-cards">

            <?php
            $news_query = new WP_Query([
                'post_type' => 'post',
                'post_status' => 'publish',
                'posts_per_page' => 1
            ]);

            if ($news_query->have_posts()) {
                while ($news_query->have_posts()) {
                    $news_query->the_post();
            ?>

                    <article class="news-card">

                        <!-- Nyhetens text -->
                        <div class="news-text">
                            <h4><?php the_title(); ?></h4>
                            <?php the_excerpt(); ?>
                        </div>

                        <!-- Nyhetens bild -->
                        <div class="news-card-image">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>

                    </article>

            <?php
                }
                wp_reset_postdata();
            }
            ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>