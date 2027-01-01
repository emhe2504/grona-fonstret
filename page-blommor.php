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

    // Hämta huvudkategorin Blommor
    $category = get_term_by('slug', 'blommor', 'product_category');

    if ($category && !is_wp_error($category)) :

        // Hämta Blommors underkategorier
        $subcategories = get_terms([
            'taxonomy' => 'product_category',
            'hide_empty' => true,
            'parent' => $category->term_id,
            'orderby' => 'name',
            'order' => 'DESC'
        ]);

        if (!empty($subcategories) && !is_wp_error($subcategories)) :

            foreach ($subcategories as $subcategory) :
            ?>

                <section class="product-section">

                    <h2><?php echo esc_html($subcategory->name); ?></h2>

                    <?php
                    // Hämta eventuella under-underkategorier
                    $child_categories = get_terms([
                        'taxonomy' => 'product_category',
                        'hide_empty' => true,
                        'parent' => $subcategory->term_id,
                        'orderby' => 'name',
                        'order' => 'ASC'
                    ]);

                    // Om underkategorier finns
                    if (!empty($child_categories) && !is_wp_error($child_categories)) :

                        foreach ($child_categories as $child_category) :
                    ?>

                            <h3><?php echo esc_html($child_category->name); ?></h3>

                            <div class="product-grid">

                                <?php
                                // Hämta produkter i under-underkategorin
                                $products = new WP_Query([
                                    'post_type' => 'product',
                                    'posts_per_page' => -1,
                                    'orderby' => 'date',
                                    'order' => 'ASC',
                                    'tax_query' => [
                                        [
                                            'taxonomy' => 'product_category',
                                            'field' => 'term_id',
                                            'terms' => $child_category->term_id
                                        ]
                                    ]
                                ]);

                                if ($products->have_posts()) :
                                    while ($products->have_posts()) :
                                        $products->the_post();
                                ?>

                                        <article class="product-card">

                                            <div class="product-image <?php echo ($child_category->slug === 'kistdekorationer') ? 'coffin-image' : ''; ?>">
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

                    // Om underkategorier saknas: hämta produkter direkt
                    else :
                        ?>

                        <div class="product-grid">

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
    endif;
    ?>

</main>

<?php get_footer(); ?>