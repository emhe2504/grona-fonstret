<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png"
        href="<?php echo esc_url(get_theme_file_uri('/images/favicon.png')); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">

        <div class="header-top">

            <div class="header-logo">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    bloginfo('name');
                }
                ?>
            </div>

            <div class="header-brand">
    <span class="site-name"><?php bloginfo('name'); ?></span>
    <p class="site-subtitle">
        <?php echo esc_html(get_theme_mod('header_subtitle', 'BLOMSTERHANDEL OCH FLORIST')); ?>
    </p>
</div>

        </div>

        <nav class="main-navigation" aria-label="Huvudmeny">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'main-menu',
                'fallback_cb' => false
            ]);
            ?>
        </nav>

    </header>