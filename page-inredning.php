<?php get_header(); ?>

<!-- Hämta och visa innehållet på Inredning-sidan -->
<main class="interior-page">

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
            // Hämta huvudkategorin Inredning
            $category = get_term_by('slug', 'inredning', 'product_category');

            if ($category && !is_wp_error($category)) :
            ?>

                <section class="product-section">

                    <?php
                    // Hämta underkategorier
                    $subcategories = get_terms([
                        'taxonomy' => 'product_category',
                        'hide_empty' => true,
                        'parent' => $category->term_id,
                        'orderby' => 'name',
                        'order' => 'DESC'
                    ]);
                    ?>

                    <!-- Skriva ut namn på underkategorier -->
                    <?php if (!empty($subcategories) && !is_wp_error($subcategories)) : ?>

                        <?php foreach ($subcategories as $subcategory) : ?>

                            <div class="product-category">

                                <h2><?php echo esc_html($subcategory->name); ?></h2>

                                <div class="product-grid">

                                    <?php
                                    // Hämta produkter i underkategorin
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

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </section>

            <?php endif; ?>

    <?php
        }
    }
    ?>

</main>

<?php get_footer(); ?>