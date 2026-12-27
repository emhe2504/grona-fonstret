<?php get_header(); ?>

<!-- Hämta och visa innehållet på Blommor-sidan -->
<main class="flowers-page">

    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>

            <article>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>

        <?php
        }
    }

    // Hämta alla huvudkategorier
    $categories = get_terms([
        'taxonomy' => 'product_category',
        'hide_empty' => true,
        'parent' => 0,
        'orderby' => 'name',
        'order' => 'DESC'
    ]);

    if (!empty($categories) && !is_wp_error($categories)) :

        foreach ($categories as $category) :
        ?>

            <section class="product-section">

                <h2><?php echo esc_html($category->name); ?></h2>

                <?php
                // Hämta underkategorier
                $subcategories = get_terms([
                    'taxonomy' => 'product_category',
                    'hide_empty' => true,
                    'parent' => $category->term_id,
                    'orderby' => 'name',
                    'order' => 'ASC'
                ]);

                if (!empty($subcategories) && !is_wp_error($subcategories)) :

                    foreach ($subcategories as $subcategory) :
                ?>

                        <h3><?php echo esc_html($subcategory->name); ?></h3>

                        <div class="product-grid">

                            <!-- Hämta produkter i underkategorier -->
                            <?php
                            $products = new WP_Query([
                                'post_type' => 'product',
                                'posts_per_page' => -1,
                                'orderby' => 'date',
                                'order' => 'ASC',
                                'tax_query' => [
                                    [
                                        'taxonomy' => 'product_category',
                                        'field' => 'term_id',
                                        'terms' => $subcategory->term_id
                                    ]
                                ]
                            ]);

                            if ($products->have_posts()) :
                                while ($products->have_posts()) :
                                    $products->the_post();
                            ?>

                                    <!-- Visa produktkort med bild, namn och beskrivning -->
                                    <article class="product-card">

                                        <div class="product-image <?php echo ($subcategory->slug === 'kistdekorationer') ? 'coffin-image' : ''; ?>">
                                            <?php the_post_thumbnail('medium'); ?>
                                        </div>

                                        <h3><?php the_title(); ?></h3>

                                        <?php the_content(); ?>

                                    </article>

                            <?php
                                endwhile;
                            endif;

                            wp_reset_postdata();
                            ?>

                        </div>

                    <?php
                    endforeach;

                else :
                    ?>

                    <div class="product-grid">

                        <!-- Hämta produkter i huvudkategorier -->
                        <?php
                        $products = new WP_Query([
                            'post_type' => 'product',
                            'posts_per_page' => -1,
                            'orderby' => 'date',
                            'order' => 'ASC',
                            'tax_query' => [
                                [
                                    'taxonomy' => 'product_category',
                                    'field' => 'term_id',
                                    'terms' => $category->term_id
                                ]
                            ]
                        ]);

                        if ($products->have_posts()) :
                            while ($products->have_posts()) :
                                $products->the_post();
                        ?>

                                <!-- Visa produktkort med bild, namn och beskrivning -->
                                <article class="product-card">

                                    <div class="product-image">
                                        <?php the_post_thumbnail('medium'); ?>
                                    </div>

                                    <h3><?php the_title(); ?></h3>

                                    <?php the_content(); ?>

                                </article>

                        <?php
                            endwhile;
                        endif;

                        wp_reset_postdata();
                        ?>

                    </div>

                <?php endif; ?>

            </section>

    <?php
        endforeach;
    endif;
    ?>

</main>

<?php get_footer(); ?>