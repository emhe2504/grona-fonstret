<?php get_header(); ?>

<main>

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

</main>

<?php get_footer(); ?>