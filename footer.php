<footer class="site-footer">

    <div class="footer-brand">
        <h2><?php bloginfo('name'); ?></h2>
        <p><?php echo esc_html(get_theme_mod('header_subtitle', 'BLOMSTERHANDEL OCH FLORIST')); ?></p>
    </div>

    <div class="footer-content">

        <div class="footer-contact">
            <h3><?php echo esc_html(get_theme_mod('footer_contact_heading', 'Hitta hit')); ?></h3>
            <p><?php echo esc_html(get_theme_mod('footer_address')); ?></p>
            <p><?php echo esc_html(get_theme_mod('footer_postal_address')); ?></p>
            <p>Telefon: <?php echo esc_html(get_theme_mod('footer_phone')); ?></p>
            <p>E-post: <?php echo esc_html(get_theme_mod('footer_email')); ?></p>
        </div>

        <div class="footer-hours">
            <h3><?php echo esc_html(get_theme_mod('footer_hours_heading', 'Öppettider')); ?></h3>
            <p>Mån-fre: <?php echo esc_html(get_theme_mod('footer_hours_weekdays')); ?></p>
            <p>Lör: <?php echo esc_html(get_theme_mod('footer_hours_saturday')); ?></p>
            <p>Sön: <?php echo esc_html(get_theme_mod('footer_hours_sunday')); ?></p>
        </div>

        <div class="footer-explore">
            <h3 class="explore-head"><?php echo esc_html(get_theme_mod('footer_explore_heading', 'Utforska')); ?></h3>

            <?php
            wp_nav_menu([
                'theme_location' => 'footer-menu',
                'container' => false,
                'menu_class' => 'footer-menu',
                'fallback_cb' => false
            ]);
            ?>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo wp_date('Y'); ?> <?php bloginfo('name'); ?> - <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">
                Integritetspolicy
            </a></p>
    </div>

</footer>

<?php wp_footer(); ?>
</body>

</html>